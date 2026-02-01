<?php

namespace App\Http\Controllers\Student;

use App\Exports\ImportStudentTemplates;
use App\Exports\StudentExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\StudentRequest;
use App\Imports\StudentImports;
use App\Models\Assignment;
use App\Models\Book;
use App\Models\BookLoan;
use App\Models\Course;
use App\Models\Major;
use App\Models\Quiz;
use App\Models\Student;
use App\Models\StudentClass;
use App\Models\User;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Vinkla\Hashids\Facades\Hashids;
use Yajra\DataTables\DataTables;

class StudentController extends Controller
{
    public function index()
    {
        $data = [
            'title' => getMenuLabel('data-siswa'),
            'mods' => 'student',
        ];

        return view(
            $this->defaultLayout,
            $data,
        );
    }

    public function getData()
    {
        return DataTables::of(Student::query())
            ->addColumn('hashid', function ($data) {
                return Hashids::encode($data->id);
            })
            ->addColumn('uid', function ($data) {
                return $data->uid;
            })
            ->make();
    }

    public function getSkillAssignment(Student $student)
    {
        $studyYear = getStudyYear();
        $studyYearId = $studyYear ? $studyYear->id : null;
        $activeClass = $student->classForStudyYear($studyYearId);

        if (!$activeClass || !$studyYearId) {
            $assignments = collect([]);
        } else {
            $courseIds = Course::where('study_year_id', $studyYearId)
                ->where('class_group_id', $activeClass->class_group_id)
                ->where('status', 'open')
                ->pluck('id');

            $assignments = Assignment::with([
                'course.subject',
                'assignmentAttachment',
                'skill_assessment' => function ($q) use ($student) {
                    $q->where('student_id', $student->id);
                }
            ])
                ->whereIn('course_id', $courseIds)
                ->where('type', 'skill')
                ->orderBy('created_at', 'desc')
                ->get();
        }

        $data = [
            'title' => 'Detail Tugas Keterampilan - ' . $student->name,
            'student' => $student,
            'assignments' => $assignments,
            'type' => 'skill'
        ];

        return view($this->defaultLayout('student.skill_assignment.index'), $data);
    }

    /**
     * Display a listing of knowledge assignments for the student.
     */
    public function getKnowledgeAssignment(Student $student)
    {
        $studyYearId = \getStudyYear() ? \getStudyYear()->id : null;
        $activeClass = $student->classForStudyYear($studyYearId);

        if (!$activeClass || !$studyYearId) {
            $assignments = collect([]);
        } else {
            $courseIds = Course::where('study_year_id', $studyYearId)
                ->where('class_group_id', $activeClass->class_group_id)
                ->where('status', 'open')
                ->pluck('id');

            $assignments = Assignment::with([
                'course.subject',
                'assignmentAttachment',
                'knowledge_assessment' => function ($q) use ($student) {
                    $q->where('student_id', $student->id);
                }
            ])
                ->whereIn('course_id', $courseIds)
                ->where('type', 'knowledge')
                ->orderBy('created_at', 'desc')
                ->get();
        }

        $data = [
            'title' => 'Detail Tugas Pengetahuan - ' . $student->name,
            'student' => $student,
            'assignments' => $assignments,
            'type' => 'knowledge'
        ];

        return view($this->defaultLayout('student.knowledge_assignment.index'), $data);
    }

    /**
     * Display a listing of quizzes for the student.
     */
    public function getQuiz(Student $student)
    {
        $studyYearId = \getStudyYear() ? \getStudyYear()->id : null;
        $activeClass = $student->classForStudyYear($studyYearId);

        if (!$activeClass || !$studyYearId) {
            $quizzes = collect([]);
        } else {
            $courseIds = Course::where('study_year_id', $studyYearId)
                ->where('class_group_id', $activeClass->class_group_id)
                ->where('status', 'open')
                ->pluck('id');

            $quizzes = Quiz::with([
                'course.subject',
                'attempts' => function ($q) use ($student) {
                    $q->where('student_id', $student->id)
                        ->orderBy('created_at', 'desc');
                }
            ])
                ->whereIn('course_id', $courseIds)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        $data = [
            'title' => 'Detail Quiz - ' . $student->name,
            'student' => $student,
            'quizzes' => $quizzes
        ];

        return view($this->defaultLayout('student.quiz.index'), $data);
    }

    public function showQuiz(Student $student, Quiz $quiz)
    {
        $attempts = $quiz->attempts()->where('student_id', $student->id)->orderBy('created_at', 'desc')->get();
        $data = [
            'title' => 'Detail Quiz - ' . $quiz->title,
            'student' => $student,
            'quiz' => $quiz,
            'attempts' => $attempts
        ];

        return view($this->defaultLayout('student.quiz.show'), $data);
    }

    public function resultQuiz(Student $student, Quiz $quiz)
    {
        $data = [
            'title' => 'Hasil Quiz - ' . $quiz->title,
            'student' => $student,
            'quiz' => $quiz
        ];

        return view($this->defaultLayout('student.quiz.result'), $data);
    }

    public function downloadKnowledgeAssignment(Student $student, $filename)
    {
        $filePath = storage_path('app/assignment_attachment/' . $filename);

        if (file_exists($filePath)) {
            return response()->download($filePath);
        } else {
            return redirect()->back()->with('error', 'File not found.');
        }
    }

    public function downloadSkillAssignment(Student $student, $filename)
    {
        $filePath = storage_path('app/skill_attachment/' . $filename);

        if (file_exists($filePath)) {
            return response()->download($filePath);
        } else {
            return redirect()->back()->with('error', 'File not found.');
        }
    }

    public function downloadKnowledgeAssignmentTugas(Student $student, $filename)
    {
        $filePath = storage_path('app/knowledge-assessments/' . $filename);
        if (file_exists($filePath)) {
            return response()->download($filePath);
        } else {
            return redirect()->back()->with('error', 'File not found.');
        }
    }

    public function downloadSkillAssignmentTugas(Student $student, $filename)
    {
        $filePath = storage_path('app/skill-assessments/' . $filename);
        if (file_exists($filePath)) {
            return response()->download($filePath);
        } else {
            return redirect()->back()->with('error', 'File not found.');
        }
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Siswa',
            'mods' => 'student',
            'action' => route('student.store'),
            'majors' => Major::active()->get()
        ];

        return view($this->defaultLayout('student.form'), $data);
    }

    public function store(StudentRequest $request)
    {
        DB::beginTransaction();
        try {
            // Check if student with same identity_number or email exists (including soft-deleted)
            $existingStudent = Student::withTrashed()
                ->where('identity_number', $request->identity_number)
                ->orWhere('email', $request->email)
                ->first();

            if ($existingStudent) {
                if ($existingStudent->trashed()) {
                    // Restore soft-deleted student and update data
                    $existingStudent->restore();

                    // Handle file upload for restored student
                    if ($request->hasFile('file')) {
                        $filePicture = $request->file('file');
                        $fileNameUser = 'users_' . rand(0, 999999999) . '_' . rand(0, 9999999999) . '.' . $filePicture->getClientOriginalExtension();
                        $fileNameStudent = 'students_' . rand(0, 999999999) . '_' . rand(0, 9999999999) . '.' . $filePicture->getClientOriginalExtension();

                        Storage::disk('public')->put('storages/assets/images/users/' . $fileNameUser, file_get_contents($filePicture));
                        Storage::disk('public')->put('storages/assets/images/students/' . $fileNameStudent, file_get_contents($filePicture));
                    } else {
                        $fileNameUser = 'default.png';
                        $fileNameStudent = $existingStudent->picture ?: 'default.png';
                    }

                    // Update student data
                    $existingStudent->update([
                        'major_id' => Hashids::decode($request->major_id)[0],
                        'identity_number' => $request->identity_number,
                        'name' => $request->name,
                        'gender' => $request->gender,
                        'birthplace' => $request->birthplace,
                        'birthdate' => $request->birthdate,
                        'email' => $request->email,
                        'phone_number' => $request->phone_number,
                        'parent_phone_number' => $request->parent_phone_number,
                        'picture' => $fileNameStudent,
                        'address' => $request->address,
                        'status' => true
                    ]);

                    // Check if user exists, if not create new one
                    $user = User::withTrashed()
                        ->where(['userable_type' => Student::class, 'userable_id' => $existingStudent->id])
                        ->first();

                    if ($user) {
                        if ($user->trashed()) {
                            $user->restore();
                        }
                        $user->update([
                            'picture' => $fileNameUser,
                            'name' => $request->name,
                            'email' => $request->email,
                            'username' => $request->identity_number,
                            'password' => Hash::make($request->identity_number),
                            'status' => true
                        ]);
                    } else {
                        $user = User::create([
                            'userable_type' => Student::class,
                            'userable_id' => $existingStudent->id,
                            'picture' => $fileNameUser,
                            'name' => $request->name,
                            'email' => $request->email,
                            'username' => $request->identity_number,
                            'password' => Hash::make($request->identity_number)
                        ]);
                        $user->assignRole('Siswa');
                    }

                    DB::commit();
                    return response()->json([
                        'message' => 'Data siswa berhasil dipulihkan dan diperbarui'
                    ]);
                } else {
                    // Student exists and not deleted - return duplicate error
                    DB::rollBack();
                    return response()->json([
                        'message' => 'Siswa dengan NISN atau email tersebut sudah terdaftar',
                        'errors' => [
                            'identity_number' => ['NISN sudah digunakan'],
                            'email' => ['Email sudah digunakan']
                        ]
                    ], 422);
                }
            }

            // Handle file upload for new student
            if ($request->hasFile('file')) {
                $filePicture = $request->file('file');
                $fileNameUser = 'users_' . rand(0, 999999999) . '_' . rand(0, 9999999999) . '.' . $filePicture->getClientOriginalExtension();
                $fileNameStudent = 'students_' . rand(0, 999999999) . '_' . rand(0, 9999999999) . '.' . $filePicture->getClientOriginalExtension();

                Storage::disk('public')->put('storages/assets/images/users/' . $fileNameUser, file_get_contents($filePicture));
                Storage::disk('public')->put('storages/assets/images/students/' . $fileNameStudent, file_get_contents($filePicture));
            } else {
                $fileNameUser = 'default.png';
                $fileNameStudent = 'default.png';
            }

            // Create new student
            $request->merge(['major_id' => Hashids::decode($request->major_id)[0], 'picture' => $fileNameStudent]);
            $student = Student::create($request->only('major_id', 'identity_number', 'name', 'gender', 'birthplace', 'birthdate', 'email', 'phone_number', 'parent_phone_number', 'picture', 'address'));

            // Create user account for the student
            $user = User::create([
                'userable_type' => Student::class,
                'userable_id' => $student->id,
                'picture' => $fileNameUser,
                'name' => $request->name,
                'email' => $request->email,
                'username' => $request->identity_number,
                'password' => Hash::make($request->identity_number)
            ]);
            $user->assignRole('Siswa');

            DB::commit();
            return response()->json([
                'message' => 'Data telah ditambahkan'
            ]);
        } catch (QueryException $e) {
            DB::rollBack();
            if ($e->getCode() == '23000') {
                return response()->json([
                    'message' => 'Data dengan NISN atau email tersebut sudah ada',
                    'errors' => [
                        'identity_number' => ['NISN mungkin sudah digunakan'],
                        'email' => ['Email mungkin sudah digunakan']
                    ]
                ], 422);
            }
            return response()->json([
                'message' => 'Terjadi kesalahan database: ' . $e->getMessage()
            ], 500);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show(Student $student)
    {
        $studyYearId = \getStudyYear() ? \getStudyYear()->id : null;

        $student->load([
            'major',
            'user',
            'studentClass' => function ($query) {
                $query->with(['classGroup.degree', 'shift', 'studyYear'])->orderBy('created_at', 'DESC');
            },
            'attendance',
            'videoCourseProgress',
            'certificates'
        ]);

        $courses = $this->getCourses($student);
        $assignmentCounts = $this->getAssignmentCounts($student);
        $progressData = $this->getProgressData($student, $courses);

        $data = [
            'title' => 'Detail Siswa',
            'mods' => 'student',
            'student' => $student,
            'courses' => $courses,
            'courseCount' => $courses->count(),
            'knowledgeAssignmentCount' => $assignmentCounts['knowledge'],
            'skillAssignmentCount' => $assignmentCounts['skill'],
            'totalAssignment' => $assignmentCounts['total'],
            'totalQuiz' => $this->getTotalQuiz($courses),
            'recentQuizzes' => $this->getRecentQuizzes($courses),
            'totalBooks' => $this->getTotalBooks(),
            'availableBooks' => $this->getAvailableBooks(),
            'myLoans' => $this->getMyLoans($student),
            'allClasses' => $student->studentClass,
            'lastLogin' => $student->user ? $student->user->last_login : null,
            'lastActivity' => $student->user ? $student->user->last_activity_at : null,
            'attendanceRate' => $progressData['attendanceRate'],
            'videoProgress' => $progressData['videoProgress'],
            'completedVideos' => $progressData['completedVideos'],
            'totalVideos' => $progressData['totalVideos'],
            'totalCertificates' => $student->certificates->count()
        ];

        return view($this->defaultLayout('student.detail'), $data);
    }

    public function edit(Student $student)
    {
        $data = [
            'title' => 'Edit Siswa',
            'mods' => 'student',
            'action' => route('student.update', $student->hashid),
            'majors' => Major::active()->get(),
            'values' => $student
        ];

        return view($this->defaultLayout('student.form'), $data);
    }

    public function update(Student $student, StudentRequest $request)
    {
        try {
            $user = User::where(['userable_type' => Student::class, 'userable_id' => $student->id])->first();

            if (!$user) {
                return response()->json([
                    'message' => 'User tidak ditemukan untuk siswa ini'
                ], 404);
            }

            if ($request->hasFile('file')) {

                if ($user->picture != 'default.png' && Storage::disk('public')->exists('storages/assets/images/users/' . $user->picture)) {
                    Storage::disk('public')->delete('storages/assets/images/users/' . $user->picture);
                }
                if ($student->picture != 'default.png' && Storage::disk('public')->exists('storages/assets/images/students/' . $student->picture)) {
                    Storage::disk('public')->delete('storages/assets/images/students/' . $student->picture);
                }

                $filePicture = $request->file('file');
                $fileNameUser = 'users_' . rand(0, 999999999);
                $fileNameStudent = 'students_' . rand(0, 999999999);
                $fileNameUser .= '_' . rand(0, 9999999999) . '.' . $filePicture->getClientOriginalExtension();
                $fileNameStudent .= '_' . rand(0, 9999999999) . '.' . $filePicture->getClientOriginalExtension();

                Storage::disk('public')->put('storages/assets/images/users/' . $fileNameUser, file_get_contents($filePicture));
                Storage::disk('public')->put('storages/assets/images/students/' . $fileNameStudent, file_get_contents($filePicture));
            } else {
                $fileNameUser = $user->picture;
                $fileNameStudent = $student->picture;
            }

            $request->merge(['major_id' => Hashids::decode($request->major_id)[0], 'picture' => $fileNameStudent]);

            $student->update($request->only(['identity_number', 'name', 'major_id', 'gender', 'birthplace', 'birthdate', 'email', 'phone_number', 'parent_phone_number', 'address', 'picture', 'uid']));

            $user->update([
                'picture' => $fileNameUser,
                'name' => $request->name,
                'email' => $request->email,
            ]);

            return response()->json([
                'message' => 'Data telah diupdate'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function updateUid(Student $student, StudentRequest $request)
    {
        try {
            $student->update(['uid' => $request->uid]);

            return response()->json([
                'message' => 'Kartu siswa berhasil ditambahkan'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'trace' => $e->getTrace()
            ]);
        }
    }


    public function updateStatus(Student $Student)
    {
        try {
            $Student->update(
                [
                    'status' => !$Student->status
                ],
            );
            return response()->json(
                [
                    'message' => 'Data telah diupdate'
                ],
            );
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ]);
        }
    }

    public function destroy(Student $student)
    {
        try {
            DB::beginTransaction();
            $user = User::where(['userable_type' => Student::class, 'userable_id' => $student->id])->first();

            if ($student->picture != 'default.png' && Storage::disk('public')->exists('storages/assets/images/students/' . $student->picture)) {
                Storage::disk('public')->delete('storages/assets/images/students/' . $student->picture);
            }

            if ($user && $user->picture != 'default.png' && Storage::disk('public')->exists('storages/assets/images/users/' . $user->picture)) {
                Storage::disk('public')->delete('storages/assets/images/users/' . $user->picture);
            }

            if ($user) {
                $user->delete();
            }

            // Delete related studentClass records
            StudentClass::where('student_id', $student->id)->delete();

            $student->forceDelete();
            DB::commit();
            return response()->json([
                'message' => 'Data telah dihapus'
            ]);
        } catch (QueryException $e) {
            DB::rollBack();
            if ($e->getCode() == '23000') {
                return response()->json([
                    'message' => 'Data tidak dapat dihapus karena sudah digunakan'
                ], 500);
            } else {
                return response()->json([
                    'message' => $e->getMessage(),
                    'trace' => $e->getTrace()
                ]);
            }
        }
    }

    public function multipleDelete(Request $request)
    {
        try {
            DB::beginTransaction();
            $id = [];
            foreach ($request->hashid as $hashid) {
                array_push($id, Hashids::decode($hashid));
            }
            $student = Student::whereIn('id', $id)->get();

            foreach ($student as $t) {
                if ($t->picture != 'default.png' && Storage::disk('public')->exists('storages/assets/images/students/' . $t->picture)) {
                    Storage::disk('public')->delete('storages/assets/images/students/' . $t->picture);
                }

                $user = User::where(['userable_type' => Student::class, 'userable_id' => $t->id])->first();
                if ($user) {
                    if ($user->picture != 'default.png' && Storage::disk('public')->exists('storages/assets/images/users/' . $user->picture)) {
                        Storage::disk('public')->delete('storages/assets/images/users/' . $user->picture);
                    }
                    $user->delete();
                }
            }

            // Delete related studentClass records
            StudentClass::whereIn('student_id', $id)->delete();

            // Force delete each student to permanently remove from database
            Student::whereIn('id', $id)->forceDelete();
            DB::commit();
            return response()->json([
                'message' => 'Data telah dihapus'
            ]);
        } catch (QueryException $e) {
            DB::rollBack();
            if ($e->getCode() == '23000') {
                return response()->json([
                    'message' => 'Data tidak dapat dihapus karena sudah digunakan'
                ], 500);
            } else {
                return response()->json([
                    'message' => $e->getMessage(),
                    'trace' => $e->getTrace()
                ]);
            }
        }
    }

    public function exportTemplate()
    {
        return Excel::download(new ImportStudentTemplates, 'Template Import Siswa.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,xls,xlsx'
        ]);

        try {
            $file = $request->file('file');

            Excel::import(new StudentImports, $file);

            return response()->json([
                'message' => 'Import data berhasil'
            ]);
        } catch (QueryException $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function export()
    {
        return Excel::download(new StudentExport, 'Data Siswa.xlsx');
    }

    private function getCourses(Student $student)
    {
        $studyYearId = \getStudyYear() ? \getStudyYear()->id : null;

        $activeClass = $student->classForStudyYear($studyYearId);
        if (!$activeClass) {
            return collect([]);
        }

        return Course::with(['teacher', 'subject'])
            ->where('study_year_id', $studyYearId)
            ->where('class_group_id', $activeClass->class_group_id)
            ->where('status', 'open')
            ->get();
    }

    private function getAssignmentCounts(Student $student)
    {
        $courses = $this->getCourses($student);
        $courseIds = $courses->pluck('id');

        $knowledgeCount = Assignment::whereIn('course_id', $courseIds)
            ->where('type', 'knowledge')
            ->count();

        $skillCount = Assignment::whereIn('course_id', $courseIds)
            ->where('type', 'skill')
            ->count();

        return [
            'knowledge' => $knowledgeCount,
            'skill' => $skillCount,
            'total' => $knowledgeCount + $skillCount
        ];
    }

    private function getRecentQuizzes($courses)
    {
        $courseIds = $courses->pluck('id');

        return Quiz::with('course.subject')
            ->whereIn('course_id', $courseIds)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
    }

    private function getTotalQuiz($courses)
    {
        $courseIds = $courses->pluck('id');

        return Quiz::whereIn('course_id', $courseIds)->count();
    }

    private function getTotalBooks()
    {
        return Book::count();
    }

    private function getAvailableBooks()
    {
        return Book::where('available_quantity', '>', 0)->count();
    }

    private function getMyLoans(Student $student)
    {
        return BookLoan::where('student_id', $student->id)->count();
    }

    private function getProgressData(Student $student, $courses)
    {
        // Calculate attendance rate
        $attendance = $student->attendance->where('type', 'school');
        $totalAttendance = $attendance->count();
        $presentAttendance = $attendance->where('status', 'present')->count();
        $attendanceRate = $totalAttendance > 0 ? ($presentAttendance / $totalAttendance) * 100 : 0;

        // Calculate video progress
        $totalVideos = $student->videoCourseProgress->count();
        $completedVideos = $student->videoCourseProgress->where('is_completed', true)->count();
        $videoProgress = $totalVideos > 0 ? ($completedVideos / $totalVideos) * 100 : 0;

        return [
            'attendanceRate' => round($attendanceRate, 2),
            'videoProgress' => round($videoProgress, 2),
            'completedVideos' => $completedVideos,
            'totalVideos' => $totalVideos
        ];
    }
}
