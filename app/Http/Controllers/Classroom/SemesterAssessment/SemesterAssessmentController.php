<?php

namespace App\Http\Controllers\Classroom\SemesterAssessment;

use App\Exports\SemesterAssessmentExport;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\SemesterAssessment;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Vinkla\Hashids\Facades\Hashids;
use Yajra\DataTables\DataTables;

class SemesterAssessmentController extends Controller
{

    public function index()
    {
        $course = getClassroomInfo();
        $currentStudyYear = getStudyYear();
        
        // Get available semester-type quiz only for this course that matches current study year and semester
        $quiz = Quiz::where('course_id', $course->id)
            ->where('is_active', true)
            ->where('quiz_type', 'semester')
            ->first();
        
        // Prepare quiz data for JavaScript if exists
        $quizData = $quiz ? [
            'id' => $quiz->id,
            'title' => $quiz->title,
            'type' => $quiz->getQuizTypeLabel()
        ] : null;
        
        // Get quiz attempts if quiz exists
        $attemptsData = [];
        if ($quiz) {
            $quizAttempts = QuizAttempt::where('quiz_id', $quiz->id)
                ->whereNotNull('submitted_at')
                ->with('student')
                ->get()
                ->groupBy('student_id');
            
            // Prepare attempts data for JavaScript
            $attemptsData = $quizAttempts->map(function($attempts, $studentId) {
                return [
                    'student_id' => $studentId,
                    'percentage' => $attempts->first()->percentage // Only one semester quiz
                ];
            })->values()->all();
        }
        
        $data = [
            'title' => getMenuLabel('penilaian-semester'),
            'mods' => 'semester_assessment',
            'quizData' => $quizData,
            'attemptsData' => $attemptsData
        ];

        return view($this->defaultLayout('classroom.semester-assessment.index'), $data);
    }

    public function getData(Course $course)
    {
        return DataTables::of(Student::whereHas('studentClass', function($q) use ($course){
            $q->where('class_group_id', $course->class_group_id);
        })->with(['semesterAssessment' => function($q) use ($course){
            $q->where([
                'course_id' => $course->id,
                'study_year_id' => getStudyYear()->id,
                'semester' => getStudyYear()->semester
            ]);
        }]))->addColumn('ttl', function($q){
            return $q->birthplace .', '. Carbon::parse($q->birthdate)->format('d M Y');
        })->make();
    }

    public function storeOrUpdate(Course $course, Request $request)
    {
        try {
            foreach($request->student_id as $key=>$val){
                $score = $request->score[$key] !== null && $request->score[$key] !== '' ? $request->score[$key] : 0;

                $check = SemesterAssessment::where([
                    'course_id' => $course->id,
                    'student_id' => Hashids::decode($request->student_id[$key])[0],
                    'study_year_id' => getStudyYear()->id,
                    'semester' => getStudyYear()->semester
                ]);

                if($check->count() > 0){
                    $data = $check->first();

                    if($data->score != $score){
                        $check->update([
                            'score' => $score
                        ]);
                    }
                } else {
                    SemesterAssessment::create([
                        'course_id' => $course->id,
                        'student_id' => Hashids::decode($request->student_id[$key])[0],
                        'study_year_id' => getStudyYear()->id,
                        'semester' => getStudyYear()->semester,
                        'score' => $score
                    ]);
                }
            }

            return response()->json([
                'message' => 'Data telah ditambahkan'
            ]);
        } catch(\Exception $e){
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ], 500);
        }
    }

    public function export(Course $course)
    {
        $filename = 'Nilai Semester '. (getStudyYear()->semester % 2 == 0 ? 'Genap' : 'Ganjil') .' Kelas '. $course->classGroup->degree->number .' '. $course->classGroup->name .'_'. $course->subject->name .' Tahun Ajaran '. getStudyYear()->year .'.xlsx';
        return Excel::download(new SemesterAssessmentExport($course, getStudyYear()), $filename);
    }

}
