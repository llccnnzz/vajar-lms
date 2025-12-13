<?php

namespace App\Http\Controllers\Dashboard\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentRequest;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Book;
use App\Models\BookLoan;
use App\Models\Course;
use App\Models\Ebook;
use App\Models\EbookAccess;
use App\Models\Quiz;
use App\Models\Student;
use App\Models\StudentClass;
use App\Models\User;
use App\Models\VideoConference;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class StudentDashboardController extends Controller
{
    public function index()
    {

        $courses = $this->getCourse();

        // Get assignment counts filtered by student's classes
        $assignmentCounts = $this->getAssignmentCounts();
        $knowledgeAssignment = $assignmentCounts['knowledge'];
        $skillAssignment = $assignmentCounts['skill'];
        $totalAssignment = $assignmentCounts['total'];

        $data = [
            'title' => getMenuLabel('dashboard'),
            'courses' => $courses,
            'mods' => 'student_dashboard_index',
            'videoConferences' => $this->getVideoConferences($courses),
            'announcements' => $this->getAnnouncements(),
            'knowledgeAssignment' => $knowledgeAssignment,
            'skillAssignment' => $skillAssignment,
            'totalAssignment' => $totalAssignment,
            'recentQuizzes' => $this->getRecentQuizzes($courses),
            'totalQuiz' => $this->getTotalQuiz($courses),
            'totalBooks' => $this->getTotalBooks(),
            'availableBooks' => $this->getAvailableBooks(),
            'myLoans' => $this->getMyLoans(),
            'catalogEbookCount' => $this->getCatalogEbookCount(),
            'myEbookAccessCount' => $this->getMyEbookAccessCount()
        ];

        return view($this->defaultLayout('dashboard.index'), $data);
    }

    protected function getCourse()
    {
        $studyYear = getStudyYear();
        $student = getStudentInfo();

        if (!$student || !$studyYear) {
            return collect([]);
        }

        $studentClass = $student->classForStudyYear($studyYear->id);
        if (!$studentClass) {
            return collect([]);
        }

        $course = Course::where('class_group_id', $studentClass->class_group_id)
            ->where(['study_year_id' => $studyYear->id, 'semester' => $studyYear->semester, 'status' => 'open'])
            ->with(['teacher', 'subject', 'classGroup.studentClass', 'classGroup.major', 'classGroup.degree', 'studyYear', 'basicComptence', 'videoConference', 'assignment'])
            ->orderBy('created_at', 'desc')
            ->get();
        return $course;
    }

    protected function getAnnouncements()
    {
        $announcements = Announcement::whereIn('recipient', ['all', 'students'])
            ->where('status', true)
            ->where('start_time', '<=', Carbon::now())
            ->where('end_time', '>=', Carbon::now())
            ->get();
        return $announcements;
    }

    protected function getVideoConferences($courses)
    {
        if (count($courses) <= 0) {
            return collect([]);
        }
        $coursesIds = $courses->pluck('id');
        $videoConferenses = VideoConference::whereIn('course_id', $coursesIds->toArray())->with(['course'])->whereDate('start_time', Carbon::today())->orderBy('start_time', 'ASC')->where('end_time', null)->get();
        return $videoConferenses;
    }

    protected function getRecentQuizzes($courses)
    {
        if (count($courses) <= 0) {
            return collect([]);
        }
        $coursesIds = $courses->pluck('id');
        $quizzes = Quiz::whereIn('course_id', $coursesIds->toArray())
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('start_date')
                    ->orWhere('start_date', '<=', Carbon::now());
            })
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhere('end_date', '>=', Carbon::now());
            })
            ->with(['course.subject'])
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();
        return $quizzes;
    }

    protected function getTotalQuiz($courses)
    {
        if (count($courses) <= 0) {
            return 0;
        }
        $coursesIds = $courses->pluck('id');
        $totalQuiz = Quiz::whereIn('course_id', $coursesIds->toArray())
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('start_date')
                    ->orWhere('start_date', '<=', Carbon::now());
            })
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhere('end_date', '>=', Carbon::now());
            })
            ->count();
        return $totalQuiz;
    }

    public function profile()
    {
        $data = [
            'title' => 'Profile',
            'mods' => 'teacher_dashboard',
        ];

        return view($this->defaultLayout('dashboard.student.profile'), $data);
    }

    public function updateProfile(Request $request)
    {
        $data = [
            'title' => 'Update Profile',
            'mods' => 'student_dashboard',
            'action' => route('students.profile.update-profile'),
        ];

        return view($this->defaultLayout('dashboard.student.update_profile'), $data);
    }
    public function updateStudentProfile(StudentRequest $request)
    {
        try {
            $student = getInfoLogin()->userable;

            if ($request->hasFile('picture')) {
                $pathUser = public_path('storages/assets/images/users');
                if (file_exists($pathUser . '/' . getInfoLogin()->picture) && getInfoLogin()->picture != 'default.png') {
                    File::delete($pathUser . '/' . getInfoLogin()->picture);
                }
                $pathStudent = public_path('storages/assets/images/students');
                if (file_exists($pathStudent . '/' . $student->picture) && $student->picture != 'default.png') {
                    File::delete($pathStudent . '/' . $student->picture);
                }
                $fileUser = $request->file('picture');
                $fileStudent = $request->file('picture');
                $fileNameUser = 'users_' . rand(0, 999999999);
                $fileNameStudent = 'students_' . rand(0, 999999999);
                $fileNameUser .= '_' . rand(0, 9999999999) . '.' . $fileUser->getClientOriginalExtension();
                $fileNameStudent .= '_' . rand(0, 9999999999) . '.' . $fileStudent->getClientOriginalExtension();

                Storage::disk('public')->put('storages/assets/images/users/' . $fileNameUser, file_get_contents($fileUser));
                Storage::disk('public')->put('storages/assets/images/students/' . $fileNameStudent, file_get_contents($fileStudent));
            } else {
                $fileNameUser = User::where(['userable_type' => Student::class, 'userable_id' => $student->id])->first()->picture;
                $fileNameStudent = $student->picture;
            }
            // update student
            $student->update([
                // 'identity_number'   => $request->identity_number,
                'name' => $request->name,
                'gender' => $request->gender,
                'phone_number' => $request->phone_number,
                'email' => $request->email,
                'birthplace' => $request->birthplace,
                'birthdate' => $request->birthdate,
                'address' => $request->address,
                'parent_phone_number' => $request->parent_phone_number,
                'picture' => $fileNameStudent,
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
        $student = \getStudentInfo();
        return BookLoan::where('student_id', $student->id)
            ->where('status', 'borrowed')
            ->count();
    }

    protected function getAssignmentCounts()
    {
        $studentId = getInfoLogin()->userable_id;
        $activeStudyYear = getStudyYear();

        // Get class group IDs from student classes for the active study year
        $classGroupIds = StudentClass::where('student_id', $studentId)
            ->where('study_year_id', $activeStudyYear->id)
            ->pluck('class_group_id')
            ->toArray();

        if (empty($classGroupIds)) {
            return [
                'knowledge' => 0,
                'skill' => 0,
                'total' => 0
            ];
        }

        // Count assignments filtered by class group, active study year, and open course status
        $knowledgeAssignment = Assignment::whereHas('course', function ($query) use ($classGroupIds, $activeStudyYear) {
            $query->whereIn('class_group_id', $classGroupIds)
                ->where('study_year_id', $activeStudyYear->id)
                ->where('status', 'open');
        })
            ->where('type', 'knowledge')
            ->where('is_uploaded', true)
            ->count();

        $skillAssignment = Assignment::whereHas('course', function ($query) use ($classGroupIds, $activeStudyYear) {
            $query->whereIn('class_group_id', $classGroupIds)
                ->where('study_year_id', $activeStudyYear->id)
                ->where('status', 'open');
        })
            ->where('type', 'skill')
            ->where('is_uploaded', true)
            ->count();

        return [
            'knowledge' => $knowledgeAssignment,
            'skill' => $skillAssignment,
            'total' => $knowledgeAssignment + $skillAssignment
        ];
    }

    protected function getCatalogEbookCount()
    {
        $student = \getStudentInfo();
        $ebookIdsWithAccess = EbookAccess::where('student_id', $student->id)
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
        $student = \getStudentInfo();
        return EbookAccess::where('student_id', $student->id)
            ->whereIn('status', ['pending', 'approved'])
            ->count();
    }
}
