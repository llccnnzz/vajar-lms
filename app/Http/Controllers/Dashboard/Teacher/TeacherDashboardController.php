<?php

namespace App\Http\Controllers\Dashboard\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\TeacherRequest;
use App\Models\Announcement;
use App\Models\Book;
use App\Models\BookLoan;
use App\Models\ClassGroup;
use App\Models\Course;
use App\Models\Ebook;
use App\Models\EbookAccess;
use App\Models\Major;
use App\Models\StudentClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Vinkla\Hashids\Facades\Hashids;

class TeacherDashboardController extends Controller
{
    public function index()
    {
        $data = [
            'title' => getMenuLabel('dashboard'),
            'courses' => $this->getCourse(),
            'mods' =>    'teacher_dashboard',
            'announcements' => $this->getAnnouncements(),
            'courseCount' => $this->getCourseCount()->count(),
            'classCount' => $this->getClassCount()->count(),
            'studentCount' => $this->getStudentCount($this->getClassCount()),
            'majorCount' => $this->getMajorCount($this->getClassCount()),
            'majors' => Major::active()->get(),
            'totalBooks' => $this->getTotalBooks(),
            'availableBooks' => $this->getAvailableBooks(),
            'myLoans' => $this->getMyLoans(),
            'catalogEbookCount' => $this->getCatalogEbookCount(),
            'myEbookAccessCount' => $this->getMyEbookAccessCount()
        ];

        return view($this->defaultLayout('dashboard.index'), $data);
    }

    protected function getCourseCount()
    {
        $courses = Course::select('subject_id')->where(['teacher_id' => auth()->user()->userable_id, 'study_year_id' => \getStudyYear()->id])->groupBy('subject_id')->get();
        return $courses;
    }
    protected function getClassCount()
    {
        $courses = Course::select('class_group_id')->where(['teacher_id' => auth()->user()->userable_id, 'study_year_id' => \getStudyYear()->id])->groupBy('class_group_id')->get();
        return $courses;
    }
    protected function getStudentCount($classGroup)
    {
        $studentCount = 0;
        foreach ($classGroup as $class) {
            $studentCount += StudentClass::where(['class_group_id' => $class->class_group_id, 'study_year_id' => getStudyYear()->id])->count();
        }
        return $studentCount;
    }

    protected function getMajorCount($classGroup)
    {
        $majorCount = 0;
        foreach ($classGroup as $class) {
            $majorCount += ClassGroup::select('major_id')->where(['id' => $class->class_group_id])->count();
        }
        return $majorCount;
    }

    protected function getAnnouncements()
    {
        $announcements = Announcement::whereIn('recipient', ['all', 'teachers'])
            ->where('status', true)
            ->where('start_time', '<=', Carbon::now())
            ->where('end_time', '>=', Carbon::now())
            ->get();
        return $announcements;
    }

    protected function getCourse()
    {
        $course = Course::where('teacher_id', getInfoLogin()->userable->id)
            ->where(['study_year_id' => \getStudyYear()->id, 'semester' => \getStudyYear()->semester])
            ->with(['teacher', 'subject', 'classGroup.studentClass', 'classGroup.major', 'classGroup.degree', 'studyYear', 'basicComptence'])
            ->orderBy('created_at', 'desc')
            ->get();
        return $course;
    }

    public function openClass(Course $course)
    {
        try {
            DB::beginTransaction();

            $newStatus = $course->status == 'open' ? 'close' : 'open';
            $course->status = $newStatus;
            $course->save();

            // When enabling course, also enable related entities if they are disabled
            if ($newStatus === 'open') {
                // Load relationships
                $course->load(['classGroup.major', 'subject']);

                // Enable ClassGroup if disabled
                if ($course->classGroup && !$course->classGroup->status) {
                    $course->classGroup->update(['status' => true]);
                }

                // Enable Major if disabled
                if ($course->classGroup && $course->classGroup->major && !$course->classGroup->major->status) {
                    $course->classGroup->major->update(['status' => true]);
                }

                // Enable Subject if disabled
                if ($course->subject && !$course->subject->status) {
                    $course->subject->update(['status' => true]);
                }
            }

            DB::commit();
            return \response()->json([
                'status' => 'success',
                'message' => 'Kelas berhasil dibuka'
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return \response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ], 500);
        }
    }

    public function profile()
    {
        $data = [
            'title' => 'Profile',
            'mods' => 'teacher_dashboard',
        ];

        return view($this->defaultLayout('dashboard.teacher.profile'), $data);
    }

    public function updateProfile(Request $request)
    {
        $data = [
            'title' => 'Update Profile',
            'mods' => 'teacher_dashboard',
            'action' => route('teachers.profile.update-profile', hashId(getInfoLogin()->userable->id)),
        ];

        return view($this->defaultLayout('dashboard.teacher.update_profile'), $data);
    }
    public function updateTeacherProfile(TeacherRequest $request, Teacher $teacher)
    {
        try {
            // $teacher = getInfoLogin()->userable;

            if ($request->hasFile('picture')) {
                $pathUser = public_path('storages/assets/images/users');
                if (file_exists($pathUser . '/' . getInfoLogin()->picture) && getInfoLogin()->picture != 'default.png') {
                    File::delete($pathUser . '/' . getInfoLogin()->picture);
                }
                $pathTeacher = public_path('storages/assets/images/teachers');
                if (file_exists($pathTeacher . '/' . $teacher->picture) && $teacher->picture != 'default.png') {
                    File::delete($pathTeacher . '/' . $teacher->picture);
                }
                $filePicture = $request->file('picture');
                $fileNameUser = 'users_' . rand(0, 999999999);
                $fileNameTeacher = 'teachers_' . rand(0, 999999999);
                $fileNameUser .= '_' . rand(0, 9999999999) . '.' . $filePicture->getClientOriginalExtension();
                $fileNameTeacher .= '_' . rand(0, 9999999999) . '.' . $filePicture->getClientOriginalExtension();

                Storage::disk('public')->put('storages/assets/images/users/' . $fileNameUser, file_get_contents($filePicture));
                Storage::disk('public')->put('storages/assets/images/teachers/' . $fileNameTeacher, file_get_contents($filePicture));
            } else {
                $fileNameUser = User::where(['userable_type' => Teacher::class, 'userable_id' => $teacher->id])->first()->picture;
                $fileNameTeacher = $teacher->picture;
            }

            // update teacher
            $teacher->update([
                'position_id' => $teacher->position_id,
                'identity_number'   => $request->identity_number,
                'name' => $request->name,
                'gender' => $request->gender,
                'phone_number' => $request->phone_number,
                'email' => $request->email,
                'birthplace' => $request->birthplace,
                'birthdate' => $request->birthdate,
                'address' => $request->address,
                'year_of_entry' => $request->year_of_entry,
                'last_education' => $request->last_education,
                'picture' => $fileNameTeacher,
            ]);
            // update user
            getInfoLogin()->update([
                'name' => $request->name,
                'email' => $request->email,
                'picture' => $fileNameUser,
            ]);
            return \response()->json([
                'status' => 'success',
                'message' => 'Profil berhasil diperbarui',
            ]);
        } catch (\Exception $e) {
            //throw $th;
            return response()->json([
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function getSubjects($id)
    {
        if ($id == 'non-jurusan') {
            $subjects = Subject::whereNull('major_id')->whereStatus(true)->get();
            $subjects = $subjects->map(function ($subject) {
                return [
                    'value' => $subject->hashid,
                    'label' => $subject->name,
                ];
            });
        } else {
            $ids = Hashids::decode($id)[0];
            // Check if the major is active before returning subjects
            $major = Major::where('id', $ids)->where('status', true)->first();
            if (!$major) {
                return response()->json([]);
            }
            $subjects = Subject::where('major_id', $ids)->whereStatus(true)->get();
            $subjects = $subjects->map(function ($subject) {
                return [
                    'value' => $subject->hashid,
                    'label' => $subject->name,
                ];
            });
        }

        return response()->json($subjects);
    }

    public function getClasses($id)
    {
        if ($id == 'non-jurusan') {
            $classGroups = ClassGroup::whereStatus(true)->withActiveMajor()->get();
            $classGroups = $classGroups->map(function ($classGroup) {
                return [
                    'value' => $classGroup->hashid,
                    'label' => $classGroup->degree->degree . ' ' . $classGroup->name,
                ];
            });
        } else {
            $ids = Hashids::decode($id)[0];
            $classGroups = ClassGroup::where('major_id', $ids)->whereStatus(true)->withActiveMajor()->get();
            $classGroups = $classGroups->map(function ($classGroup) {
                return [
                    'value' => $classGroup->hashid,
                    'label' => $classGroup->degree->degree . ' ' . $classGroup->name,
                ];
            });
        }

        return response()->json($classGroups);
    }

    public function createCourse(Request $request)
    {
        $request->validate([
            'subject_id' => 'required',
            'major_id' => 'required',
            'class_id' => 'required',
        ]);

        try {
            $subject = Subject::find(Hashids::decode($request->subject_id)[0]);
            $class_group = ClassGroup::find(Hashids::decode($request->class_id)[0]);
            $check = Course::where([
                'teacher_id' => getInfoLogin()->userable_id,
                'subject_id' => $subject->id,
                'class_group_id' => $class_group->id,
                'study_year_id' => getStudyYear()->id
            ]);

            if ($check->count() > 0) {
                return response()->json([
                    'message' => 'Data Mata Pelajaran dan Kelas sudah tersedia'
                ], 500);
            } else {
                Course::create([
                    'class_group_id' => Hashids::decode($request->class_id)[0],
                    'teacher_id' => getInfoLogin()->userable_id,
                    'subject_id' => Hashids::decode($request->subject_id)[0],
                    'study_year_id' => getStudyYear()->id,
                    'thumbnail' => 'default-course.png',
                    'semester' => getStudyYear()->semester,
                    'number_of_meetings' => 16,
                    'description' => 'Kelas ' . $subject->name . ' Kelas ' . $class_group->degree->number . ' ' . $class_group->name,
                    'status' => 'close'
                ]);
            }

            return response()->json([
                'message' => 'Kelas telah ditambahkan'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ], 500);
        }
    }

    protected function getTotalBooks()
    {
        return Book::count();
    }

    protected function getAvailableBooks()
    {
        return Book::where('available_quantity', '>', 0)->count();
    }

    protected function getMyLoans()
    {
        $teacher = getInfoLogin()->userable;
        return BookLoan::where('teacher_id', $teacher->id)
            ->whereIn('status', ['borrowed', 'pending'])
            ->count();
    }

    protected function getCatalogEbookCount()
    {
        $teacher = getInfoLogin()->userable;
        $ebookIdsWithAccess = EbookAccess::where('teacher_id', $teacher->id)
            ->whereIn('status', ['pending', 'approved'])
            ->pluck('ebook_id')
            ->toArray();

        $catalogQuery = Ebook::query();
        if (!empty($ebookIdsWithAccess)) {
            $catalogQuery->whereNotIn('id', $ebookIdsWithAccess);
        }

        return $catalogQuery->count();
    }

    protected function getMyEbookAccessCount()
    {
        $teacher = getInfoLogin()->userable;
        return EbookAccess::where('teacher_id', $teacher->id)
            ->whereIn('status', ['pending', 'approved'])
            ->count();
    }
}
