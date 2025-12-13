<?php

namespace App\Http\Controllers\Dashboard\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuizSubmissionRequest;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Services\QuizGradingService;
use App\Services\QuizSemesterSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentQuizController extends Controller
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
    public function index()
    {
        $this->authorize('read-student-quiz');

        $student = Auth::user()->userable;
        $courses = $student->studentClass()->with('classGroup.course.quizzes')->get();

        $quizzes = collect();
        foreach ($courses as $studentClass) {
            $quizzes = $quizzes->merge($studentClass->classGroup->course->pluck('quizzes')->flatten());
        }

        $quizzes = $quizzes->filter(function ($quiz) {
            return $quiz->is_active &&
                (is_null($quiz->start_date) || $quiz->start_date <= now()) &&
                (is_null($quiz->end_date) || $quiz->end_date >= now());
        });

        $data = [
            'title' => getMenuLabel('quiz'),
            'quizzes' => $quizzes,
        ];

        return view($this->defaultLayout('dashboard.student.quiz.index'), $data);
    }

    public function show(Quiz $quiz)
    {
        $this->authorize('read-student-quiz');

        $student = Auth::user()->userable;
        $attempts = $quiz->attempts()->where('student_id', $student->id)->get();

        $data = [
            'title' => 'Detail Quiz',
            'quiz' => $quiz,
            'attempts' => $attempts,
        ];

        return view($this->defaultLayout('dashboard.student.quiz.show'), $data);
    }

    public function start(Quiz $quiz)
    {
        $this->authorize('take-student-quiz');

        $student = Auth::user()->userable;

        // Check if student has remaining attempts
        $attemptsCount = $quiz->attempts()->where('student_id', $student->id)->count();
        if ($attemptsCount >= $quiz->max_attempts) {
            return redirect()
                ->route('student.quiz.show', $quiz)
                ->with('error', 'Anda telah mencapai batas maksimal percobaan quiz');
        }

        // Create new attempt
        $attempt = $quiz->attempts()->create([
            'student_id' => $student->id,
            'started_at' => now(),
            'status' => 'in_progress',
        ]);



        return redirect()->route('student.quiz.take', [$quiz, $attempt]);
    }

    public function take(Quiz $quiz, QuizAttempt $attempt)
    {
        $this->authorize('take-student-quiz');

        $student = Auth::user()->userable;

        // Verify attempt belongs to student
        if ($attempt->student_id !== $student->id) {
            abort(403);
        }

        $quiz->load(['questions.options']);

        // Create empty answer records for all questions if not exists
        foreach ($quiz->questions as $question) {
            $existingAnswer = $attempt->answers()->where('question_id', $question->id)->first();
            if (!$existingAnswer) {
                $attempt->answers()->create([
                    'question_id' => $question->id,
                    'points_earned' => 0
                ]);
            }
        }

        $data = [
            'title' => 'Mengikuti Quiz',
            'quiz' => $quiz,
            'mods' => 'take_quiz',
            'attempt' => $attempt,
        ];

        return view($this->defaultLayout('dashboard.student.quiz.take'), $data);
    }

    public function submit(QuizSubmissionRequest $request, Quiz $quiz, QuizAttempt $attempt)
    {
        $this->authorize('take-student-quiz');

        $student = Auth::user()->userable;

        // Verify attempt belongs to student
        if ($attempt->student_id !== $student->id) {
            abort(403);
        }

        // Answers should already be saved via AJAX from saveAnswer method
        // No need to create new answers here

        // Update attempt status
        $attempt->update([
            'submitted_at' => now(),
            'status' => 'completed',
        ]);

        // Use centralized grading service to calculate all scores
        $gradedAttempt = $this->gradingService->gradeQuizAttempt($attempt);

        if ($attempt->quiz->isSemesterExam()) {
            $this->syncService->syncQuizToSemesterAssessment($gradedAttempt);
        }

        return response()->json([
            'message' => 'Quiz berhasil disubmit',
            'score' => $gradedAttempt->score,
            'total_points' => $gradedAttempt->total_points,
            'percentage' => $gradedAttempt->percentage
        ]);
    }

    public function result(QuizAttempt $attempt)
    {
        $this->authorize('view-student-quiz-result');

        $student = Auth::user()->userable;

        // Verify attempt belongs to student
        if ($attempt->student_id !== $student->id) {
            abort(403);
        }

        $attempt->load(['quiz.questions.options', 'answers.selectedOption']);

        $data = [
            'title' => 'Hasil Quiz',
            'attempt' => $attempt,
        ];

        return view($this->defaultLayout('dashboard.student.quiz.result'), $data);
    }

    public function saveAnswer(Request $request, Quiz $quiz, QuizAttempt $attempt)
    {
        $this->authorize('take-student-quiz');

        $student = Auth::user()->userable;

        // Verify attempt belongs to student
        if ($attempt->student_id !== $student->id) {
            abort(403);
        }

        $questionId = $request->question_id;
        $question = $quiz->questions()->find($questionId);

        if (!$question) {
            return response()->json(['success' => false, 'message' => 'Question not found']);
        }

        // Find existing answer record
        $answer = $attempt->answers()->where('question_id', $questionId)->first();
        if (!$answer) {
            return response()->json(['success' => false, 'message' => 'Answer not found. Please refresh and try again.']);
        }

        // Update answer based on question type
        if ($request->has('option_id')) {
            // Single choice
            $answer->update([
                'selected_option_id' => $request->option_id,
                'answer_text' => null,
                'answer_image' => null
            ]);
        } elseif ($request->has('option_ids')) {
            // Multiple choice - don't use json_encode, model has 'array' cast
            $answer->update([
                'selected_option_ids' => $request->option_ids,
                'answer_text' => null,
                'answer_image' => null
            ]);
        } elseif ($request->has('text')) {
            // Text answer
            $answer->update([
                'answer_text' => $request->text,
                'selected_option_id' => null,
                'selected_option_ids' => null
            ]);
        }

        // Handle file upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storages/quiz-answers'), $filename);
            $answer->update(['answer_image' => $filename]);
        }

        // Recalculate points for this specific answer using centralized grading
        $this->gradingService->gradeQuizAttempt($attempt);

        return response()->json(['success' => true]);
    }

    public function getAnswers(Quiz $quiz, QuizAttempt $attempt)
    {
        $this->authorize('take-student-quiz');

        $student = Auth::user()->userable;

        // Verify attempt belongs to student
        if ($attempt->student_id !== $student->id) {
            abort(403);
        }

        $answers = $attempt->answers()->get()->keyBy('question_id')->map(function ($answer) {
            $data = [];

            if ($answer->selected_option_id) {
                $data['option_id'] = $answer->selected_option_id;
            }

            if ($answer->selected_option_ids) {
                // Model already casts this to array, no need for json_decode
                $data['option_ids'] = $answer->selected_option_ids;
            }

            if ($answer->answer_text) {
                $data['text'] = $answer->answer_text;
            }

            if ($answer->answer_image) {
                $data['image_filename'] = $answer->answer_image;
            }

            return $data;
        });

        return response()->json(['success' => true, 'answers' => $answers]);
    }

    public function saveAllAnswers(Request $request, Quiz $quiz, QuizAttempt $attempt)
    {
        $this->authorize('take-student-quiz');

        $student = Auth::user()->userable;

        // Verify attempt belongs to student
        if ($attempt->student_id !== $student->id) {
            abort(403);
        }

        // Update attempt status to completed
        $attempt->update([
            'submitted_at' => now(),
            'status' => 'completed',
        ]);

        // Recalculate all points for this attempt using centralized grading
        $gradedAttempt = $this->gradingService->gradeQuizAttempt($attempt);

        if ($attempt->quiz->isSemesterExam()) {
            $this->syncService->syncQuizToSemesterAssessment($gradedAttempt);
        }

        return response()->json([
            'success' => true,
            'message' => 'Quiz berhasil disubmit',
            'score' => $gradedAttempt->score,
            'total_points' => $gradedAttempt->total_points,
            'percentage' => $gradedAttempt->percentage
        ]);
    }
}
