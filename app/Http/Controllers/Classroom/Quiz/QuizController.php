<?php

namespace App\Http\Controllers\Classroom\Quiz;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuizRequest;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Services\QuizGradingService;
use App\Services\QuizSemesterSyncService;
use Illuminate\Http\Request;
use Vinkla\Hashids\Facades\Hashids;
use Yajra\DataTables\DataTables;

class QuizController extends Controller
{
    protected $gradingService;
    protected $syncService;

    public function __construct(
        QuizGradingService $gradingService,
        QuizSemesterSyncService $syncService
    ) {
        $this->gradingService = $gradingService;
        $this->syncService = $syncService;
    }
    public function index(Course $course)
    {
        $this->authorize('read-quiz');

        $data = [
            'title' => getMenuLabel('quiz'),
            'mods' => 'quiz',
            'course' => $course,
        ];

        return view($this->defaultLayout('classroom.quiz.index'), $data);
    }

    public function getData(Course $course)
    {
        $this->authorize('read-quiz');
        
        $currentStudyYear = getStudyYear();
        
        // Filter quizzes to only show those matching current study year, semester, and active course
        $quizzes = $course->quizzes()
            ->with(['questions', 'attempts'])
            ->get()
            ->filter(function($quiz) use ($course, $currentStudyYear) {
                // Ensure quiz belongs to a course that matches current study year, semester, and is open
                return $course->study_year_id == $currentStudyYear->id && 
                       $course->semester == $currentStudyYear->semester &&
                       $course->status === 'open';
            });

        return DataTables::of($quizzes)
            ->addColumn('quiz_type', function ($quiz) {
                return $quiz->quiz_type;
            })
            ->addColumn('questions_count', function ($quiz) {
                return $quiz->questions->count();
            })
            ->addColumn('attempts_count', function ($quiz) {
                return $quiz->attempts->count();
            })
            ->addColumn('hashid', function ($quiz) {
                return $quiz->hashid;
            })
            ->make();
    }

    public function getAttemptsData(Course $course, Quiz $quiz)
    {
        $this->authorize('read-quiz');

        $attempts = $quiz->attempts()->with('student')->get();

        return DataTables::of($attempts)
            ->addColumn('student_name', function ($attempt) {
                return $attempt->student->name;
            })
            ->addColumn('status_badge', function ($attempt) {
                $statusClass = $attempt->status === 'completed' ? 'success' :
                              ($attempt->status === 'in_progress' ? 'warning' : 'danger');
                $statusText = ucfirst($attempt->status);
                return "<span class='badge bg-{$statusClass}'>{$statusText}</span>";
            })
            ->addColumn('score_display', function ($attempt) {
                return $attempt->score ?? '-';
            })
            ->addColumn('percentage_display', function ($attempt) {
                return $attempt->percentage ? $attempt->percentage . '%' : '-';
            })
            ->addColumn('started_at_formatted', function ($attempt) {
                return $attempt->started_at ? $attempt->started_at->format('d/m/Y H:i') : '-';
            })
            ->addColumn('submitted_at_formatted', function ($attempt) {
                return $attempt->submitted_at ? $attempt->submitted_at->format('d/m/Y H:i') : '-';
            })
            ->addColumn('actions', function ($attempt) {
                if ($attempt->status === 'completed') {
                    return "<a href='" . route('classroom.quiz.attempt.detail', [$attempt->quiz->course, $attempt->quiz, $attempt]) . "'
                            class='btn btn-sm btn-info waves-effect' data-toggle='ajax'>
                            <i class='bx bx-show'></i> Lihat Detail
                           </a>";
                } else {
                    return "<span class='text-muted'>Belum selesai</span>";
                }
            })
            ->addColumn('hashid', function ($attempt) {
                return $attempt->hashid;
            })
            ->rawColumns(['status_badge', 'actions'])
            ->make();
    }

    public function create(Course $course)
    {
        $this->authorize('create-quiz');

        $data = [
            'title' => 'Tambah Quiz',
            'course' => $course,
        ];

        return view($this->defaultLayout('classroom.quiz.create'), $data);
    }

    public function store(QuizRequest $request, Course $course)
    {
        $this->authorize('create-quiz');

        $request->input('max_attempts', 1);
        $quiz = $course->quizzes()->create($request->validated());

        return response()->json([
            'message' => 'Data telah ditambahkan'
        ]);
    }

    public function show(Course $course, Quiz $quiz)
    {
        $this->authorize('read-quiz');

        $quiz->load(['questions.options', 'attempts.student']);

        $data = [
            'title' => 'Detail Quiz',
            'course' => $course,
            'mods' => 'quiz_question',
            'quiz' => $quiz,
        ];

        return view($this->defaultLayout('classroom.quiz.show'), $data);
    }

    public function edit(Course $course, Quiz $quiz)
    {
        $this->authorize('update-quiz');

        $data = [
            'title' => 'Edit Quiz',
            'course' => $course,
            'quiz' => $quiz,
        ];

        return view($this->defaultLayout('classroom.quiz.edit'), $data);
    }

    public function update(QuizRequest $request, Course $course, Quiz $quiz)
    {
        $this->authorize('update-quiz');

        $oldQuizType = $quiz->quiz_type;
        $quiz->update($request->validated());

        if ($oldQuizType !== $quiz->quiz_type && $quiz->isSemesterExam()) {
            $this->syncService->syncQuizForAllStudents($quiz);
        }

        return response()->json([
            'message' => 'Data telah diperbarui'
        ]);
    }

    public function destroy(Course $course, Quiz $quiz)
    {
        $this->authorize('delete-quiz');

        $quiz->delete();

        return response()->json([
            'message' => 'Data telah dihapus'
        ]);
    }

    public function attemptDetail(Course $course, Quiz $quiz, QuizAttempt $attempt)
    {
        $this->authorize('read-quiz');

        $attempt->load(['student', 'answers.question.options', 'answers.selectedOption']);

        $data = [
            'title' => 'Detail Percobaan Quiz',
            'mods' => 'quiz_attempt_detail',
            'course' => $course,
            'quiz' => $quiz,
            'attempt' => $attempt,
        ];

        return view($this->defaultLayout('classroom.quiz.attempt-detail'), $data);
    }

    public function gradeAnswer(Request $request, Course $course, Quiz $quiz, QuizAttempt $attempt)
    {
        $this->authorize('update-quiz');

        $request->validate([
            'answer_id' => 'required',
            'points_earned' => 'required|numeric|min:0',
        ]);

        $answer = $attempt->answers()->findOrFail(Hashids::decode($request->answer_id)[0]);

        // Get max points for this question
        $maxPoints = $answer->question->points;
        $pointsEarned = min($request->points_earned, $maxPoints); // Ensure points don't exceed max

        // Update points earned for all question types (MC, MS, TF, Essay)
        // This allows teacher to override auto-grading for any question type
        $answer->update([
            'points_earned' => $pointsEarned,
            'is_correct' => $pointsEarned > 0,
        ]);

        // Use centralized grading service to recalculate all scores
        $gradedAttempt = $this->gradingService->gradeQuizAttempt($attempt);

        if ($attempt->quiz->isSemesterExam()) {
            $this->syncService->syncQuizToSemesterAssessment($gradedAttempt);
        }

        return response()->json([
            'message' => 'Nilai berhasil diperbarui',
            'new_score' => $gradedAttempt->score,
            'new_total_points' => $gradedAttempt->total_points,
            'new_percentage' => $gradedAttempt->percentage,
        ]);
    }
}
