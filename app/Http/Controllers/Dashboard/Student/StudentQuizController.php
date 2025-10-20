<?php

namespace App\Http\Controllers\Dashboard\Student;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Http\Requests\QuizSubmissionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentQuizController extends Controller
{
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
            'title' => 'Quiz Tersedia',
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

        $data = [
            'title' => 'Mengikuti Quiz',
            'quiz' => $quiz,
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

        // Save answers and calculate points for each answer
        foreach ($request->answers as $questionId => $answer) {
            $answerData = [
                'question_id' => $questionId,
                'answer_text' => $answer['text'] ?? null,
                'answer_image' => $answer['image'] ?? null,
                'selected_option_id' => $answer['option_id'] ?? null,
            ];

            // For multiple_select, save array of selected option IDs
            if (isset($answer['option_ids']) && is_array($answer['option_ids'])) {
                $answerData['selected_option_ids'] = $answer['option_ids'];
            }

            $quizAnswer = $attempt->answers()->create($answerData);

            // Calculate points for this answer
            $quizAnswer->calculatePoints();
        }

        // Calculate total score
        $attempt->calculateScore();

        // Update attempt status
        $attempt->update([
            'submitted_at' => now(),
            'status' => 'completed',
        ]);

            return response()->json(['message' => 'Quiz berhasil disubmit']);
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
}
