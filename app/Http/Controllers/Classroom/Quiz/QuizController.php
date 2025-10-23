<?php

namespace App\Http\Controllers\Classroom\Quiz;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Http\Requests\QuizRequest;
use App\Services\QuizGradingService;
use Illuminate\Http\Request;
use Vinkla\Hashids\Facades\Hashids;
use Yajra\DataTables\Facades\DataTables;

class QuizController extends Controller
{
    protected $gradingService;

    public function __construct(QuizGradingService $gradingService)
    {
        $this->gradingService = $gradingService;
    }
    public function index(Course $course)
    {
        $this->authorize('read-quiz');

        $data = [
            'title' => 'Quiz Management',
            'mods' => 'quiz',
            'course' => $course,
        ];

        return view($this->defaultLayout('classroom.quiz.index'), $data);
    }

    public function getData(Course $course)
    {
        $this->authorize('read-quiz');

        $quizzes = $course->quizzes()->with(['questions', 'attempts'])->get();

        return DataTables::of($quizzes)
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

        $quiz->update($request->validated());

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

        return response()->json([
            'message' => 'Nilai berhasil diperbarui',
            'new_score' => $gradedAttempt->score,
            'new_total_points' => $gradedAttempt->total_points,
            'new_percentage' => $gradedAttempt->percentage,
        ]);
    }
}
