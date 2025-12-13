<?php

namespace App\Http\Controllers\Classroom\QuizAssessment;

use App\Exports\QuizAssessmentExport;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizAssessment;
use App\Models\QuizAttempt;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Vinkla\Hashids\Facades\Hashids;
use Yajra\DataTables\DataTables;

class QuizAssessmentController extends Controller
{

    public function index()
    {
        $course = getClassroomInfo();
        $currentStudyYear = getStudyYear();
        
        // Get available regular quizzes only for this course that match current study year and semester
        // Quizzes are linked to course, and course has study_year_id and semester
        $quizzes = Quiz::where('course_id', $course->id)
            ->where('is_active', true)
            ->where('quiz_type', 'regular')
            ->select('id', 'title', 'quiz_type')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Additional validation: Only include quizzes from courses matching current study year, semester, and active status
        $quizzes = $quizzes->filter(function($quiz) use ($course, $currentStudyYear) {
            // Course already has study_year_id and semester, quiz belongs to this course
            // So we just need to ensure the course matches current context and is open
            return $course->study_year_id == $currentStudyYear->id && 
                   $course->semester == $currentStudyYear->semester &&
                   $course->status === 'open';
        });
        
        // Prepare quiz data for JavaScript
        $quizzesData = $quizzes->map(function($quiz) {
            return [
                'id' => $quiz->id,
                'title' => $quiz->title,
                'type' => $quiz->getQuizTypeLabel()
            ];
        })->values();
        
        // Get all quiz attempts with student info
        $quizAttempts = QuizAttempt::whereIn('quiz_id', $quizzes->pluck('id'))
            ->whereNotNull('submitted_at')
            ->with('student')
            ->get()
            ->groupBy('student_id');
        
        // Prepare attempts data for JavaScript
        $attemptsData = $quizAttempts->map(function($attempts, $studentId) {
            return [
                'student_id' => $studentId,
                'attempts' => $attempts->map(function($attempt) {
                    return [
                        'quiz_id' => $attempt->quiz_id,
                        'percentage' => $attempt->percentage
                    ];
                })->values()
            ];
        })->values();
        
        $data = [
            'title' => getMenuLabel('penilaian-quiz'),
            'mods' => 'quiz_assessment',
            'quizzesData' => $quizzesData,
            'attemptsData' => $attemptsData
        ];

        return view($this->defaultLayout('classroom.quiz-assessment.index'), $data);
    }

    public function getData(Course $course)
    {
        if(\Request::ajax()){
            return DataTables::of(Student::whereHas('studentClass', function($q) use ($course){
                $q->where('class_group_id', $course->class_group_id);
            })->with(['quizAssessment' => function($q) use ($course){
                $q->where([
                    'course_id' => $course->id,
                    'study_year_id' => getStudyYear()->id,
                    'semester' => getStudyYear()->semester
                ]);
            }]))->addColumn('ttl', function($q){
                return $q->birthplace .', '. Carbon::parse($q->birthdate)->format('d M Y');
            })->make();
        } else {
            abort(403);
        }
    }

    public function storeOrUpdate(Course $course, Request $request)
    {
        if(\Request::ajax()){
            try {
                foreach($request->student_id as $key=>$val){
                    $score = $request->score[$key] !== null && $request->score[$key] !== '' ? $request->score[$key] : 0;

                    $check = QuizAssessment::where([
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
                        QuizAssessment::create([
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
        } else {
            abort(403);
        }
    }

    public function export(Course $course)
    {
        $filename = 'Nilai Quiz '. (getStudyYear()->semester % 2 == 0 ? 'Genap' : 'Ganjil') .' Kelas '. $course->classGroup->degree->number .' '. $course->classGroup->name .'_'. $course->subject->name .' Tahun Ajaran '. getStudyYear()->year .'.xlsx';
        return Excel::download(new QuizAssessmentExport($course, getStudyYear()), $filename);
    }

}

