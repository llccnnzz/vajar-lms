<?php

namespace App\Services;

use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\QuizQuestionOption;
use Illuminate\Support\Facades\DB;

class QuizGradingService
{
    /**
     * Recalculate and update score for a specific quiz attempt
     *
     * @param QuizAttempt $attempt
     * @return QuizAttempt
     */
    public function gradeQuizAttempt(QuizAttempt $attempt)
    {
        DB::transaction(function () use ($attempt) {
            // Load all necessary relationships
            $attempt->load(['quiz.questions.options', 'answers.question.options']);

            $totalPoints = 0;
            $earnedPoints = 0;

            // Get all questions for this quiz
            $questions = $attempt->quiz->questions;

            foreach ($questions as $question) {
                $totalPoints += $question->points;

                // Find the answer for this question
                $answer = $attempt->answers->where('question_id', $question->id)->first();


                if ($answer) {
                    // Check if this is a manual override (teacher has manually graded)
                    // We'll use a simple heuristic: if points_earned is set and doesn't match auto-calculated points
                    $autoCalculatedPoints = $this->calculateQuestionPoints($question, $answer);

                    if ($question->question_type === 'essay') {
                        // Essay questions: keep existing points (teacher grades manually)
                        // is_correct = null (not graded), true (>50%), false (<=50%)
                        $pointsEarned = $autoCalculatedPoints;
                        $earnedPoints += $pointsEarned;

                        // Determine is_correct based on percentage (null if not graded yet)
                        $isCorrect = null;
                        if ($answer->points_earned !== null && $answer->points_earned > 0) {
                            // Teacher has graded - check if > 50%
                            $percentage = ($answer->points_earned / $question->points) * 100;
                            $isCorrect = $percentage > 50;
                        }

                        // Update is_correct status (don't change points_earned for essay)
                        $answer->update([
                            'is_correct' => $isCorrect
                        ]);
                    } else {
                        // For MC, MS, TF: always use auto-grading
                        $pointsEarned = $autoCalculatedPoints;
                        $earnedPoints += $pointsEarned;

                        // Update points for auto-graded questions
                        $answer->update([
                            'points_earned' => $pointsEarned,
                            'is_correct' => $pointsEarned == $question->points
                        ]);
                    }
                }
            }

            // Calculate percentage
            $percentage = $totalPoints > 0 ? round(($earnedPoints / $totalPoints) * 100, 2) : 0;

            // Update the attempt record
            $attempt->update([
                'score' => $earnedPoints,
                'total_points' => $totalPoints,
                'percentage' => $percentage
            ]);
        });

        $attempt = $attempt->fresh();

        // Sync to semester assessment if quiz is semester type (automatic)
        if ($attempt->quiz->isSemesterExam() && $attempt->status === 'completed') {
            $syncService = app(QuizSemesterSyncService::class);
            $syncService->syncQuizToSemesterAssessment($attempt);
        }

        return $attempt;
    }

    /**
     * Recalculate scores for all attempts of a specific quiz
     *
     * @param Quiz $quiz
     * @return int Number of attempts updated
     */
    public function gradeQuiz(Quiz $quiz)
    {
        $attempts = $quiz->attempts()->where('status', 'completed')->get();
        $updatedCount = 0;

        foreach ($attempts as $attempt) {
            $this->gradeQuizAttempt($attempt);
            $updatedCount++;
        }

        return $updatedCount;
    }

    /**
     * Recalculate scores for all quiz attempts in the system
     *
     * @return int Number of attempts updated
     */
    public function gradeAllQuizzes()
    {
        $attempts = QuizAttempt::where('status', 'completed')
            ->with(['quiz.questions.options', 'answers.question.options'])
            ->get();

        $updatedCount = 0;

        foreach ($attempts as $attempt) {
            $this->gradeQuizAttempt($attempt);
            $updatedCount++;
        }

        return $updatedCount;
    }

    /**
     * Calculate points for a specific question based on answer
     *
     * @param QuizQuestion $question
     * @param QuizAnswer $answer
     * @return float
     */
    private function calculateQuestionPoints(QuizQuestion $question, QuizAnswer $answer)
    {
        switch ($question->question_type) {
            case 'multiple_choice':
            case 'true_false':
                return $this->calculateMultipleChoicePoints($question, $answer);

            case 'multiple_select':
                return $this->calculateMultipleSelectPoints($question, $answer);

            case 'essay':
                return $this->calculateEssayPoints($question, $answer);

            default:
                return 0;
        }
    }

    /**
     * Calculate points for multiple choice questions
     * Rule: If correct = full points, if wrong = 0 points
     * Supports both single and multiple correct answers
     *
     * @param QuizQuestion $question
     * @param QuizAnswer $answer
     * @return float
     */
    private function calculateMultipleChoicePoints(QuizQuestion $question, QuizAnswer $answer)
    {
        // Get all correct option IDs for this question (convert to int for comparison)
        $correctOptionIds = $question->options()
            ->where('is_correct', true)
            ->pluck('id')
            ->map(fn($id) => (int) $id)
            ->toArray();

        // If no correct options defined, return 0
        if (empty($correctOptionIds)) {
            return 0;
        }

        // Check if selected_option_ids is used (multiple selections stored as JSON or array)
        $selectedIds = [];

        if ($answer->selected_option_ids) {
            $ids = $answer->selected_option_ids;
            // Handle both string JSON and array
            if (is_string($ids)) {
                $ids = json_decode($ids, true) ?? [];
            }
            if (is_array($ids)) {
                $selectedIds = array_map('intval', $ids);
            }
        } elseif ($answer->selected_option_id) {
            $selectedIds = [(int) $answer->selected_option_id];
        }

        if (empty($selectedIds)) {
            return 0;
        }

        // Count correct selections using integer comparison
        $correctSelections = count(array_intersect($selectedIds, $correctOptionIds));
        $totalCorrect = count($correctOptionIds);
        $totalSelected = count($selectedIds);

        // Check for wrong selections (selected something that's not correct)
        $wrongSelections = $totalSelected - $correctSelections;

        // If all correct and no wrong selections = full points
        if ($correctSelections == $totalCorrect && $wrongSelections == 0) {
            return (float) $question->points;
        }

        // Partial credit: (correct - wrong) / total_correct * points
        // But ensure minimum is 0 (no negative points)
        $ratio = max(0, ($correctSelections - $wrongSelections)) / $totalCorrect;
        return (float) round($ratio * $question->points, 2);
    }

    /**
     * Calculate points for multiple select questions
     * Rule: (correct selections / total correct options) * points
     *
     * @param QuizQuestion $question
     * @param QuizAnswer $answer
     * @return float
     */
    private function calculateMultipleSelectPoints(QuizQuestion $question, QuizAnswer $answer)
    {
        // Get all correct option IDs (convert to int for comparison)
        $correctOptionIds = $question->options()
            ->where('is_correct', true)
            ->pluck('id')
            ->map(fn($id) => (int) $id)
            ->toArray();

        // Get selected option IDs - handle both array and JSON string
        $ids = $answer->selected_option_ids ?? [];

        // If it's a JSON string, decode it to array
        if (is_string($ids)) {
            $ids = json_decode($ids, true) ?? [];
        }

        // Ensure it's an array and convert to integers
        $selectedIds = [];
        if (is_array($ids)) {
            $selectedIds = array_map('intval', $ids);
        }

        if (empty($correctOptionIds) || empty($selectedIds)) {
            return 0;
        }

        // Count how many correct options were selected
        $correctSelections = count(array_intersect($selectedIds, $correctOptionIds));
        $totalCorrectOptions = count($correctOptionIds);

        // Calculate points based on ratio of correct selections
        $ratio = $correctSelections / $totalCorrectOptions;
        return round($ratio * $question->points, 2);
    }

    /**
     * Calculate points for essay questions
     * Rule: Essay questions must be manually graded by teacher
     * Default: 0 points, is_correct = null (not graded)
     * After grading: is_correct = true if > 50%, false if <= 50%
     *
     * @param QuizQuestion $question
     * @param QuizAnswer $answer
     * @return float
     */
    private function calculateEssayPoints(QuizQuestion $question, QuizAnswer $answer)
    {
        // Essay questions always return current points_earned (default 0)
        // Teacher must manually grade via assignEssayPoints method
        return (float) ($answer->points_earned ?? 0);
    }

    /**
     * Manually assign points for essay question
     *
     * @param QuizAnswer $answer
     * @param float $points
     * @return QuizAnswer
     */
    public function assignEssayPoints(QuizAnswer $answer, float $points)
    {
        // Validate that points don't exceed question points
        $maxPoints = $answer->question->points;
        $points = min($points, $maxPoints);
        $points = max($points, 0); // Ensure non-negative

        // Calculate is_correct: true if > 50%, false if <= 50%
        $percentage = ($points / $maxPoints) * 100;
        $isCorrect = $percentage > 50;

        $answer->update([
            'points_earned' => $points,
            'is_correct' => $isCorrect
        ]);

        // Recalculate the attempt score
        $this->gradeQuizAttempt($answer->attempt);

        return $answer;
    }

    /**
     * Get grading statistics for a quiz
     *
     * @param Quiz $quiz
     * @return array
     */
    public function getQuizGradingStats(Quiz $quiz)
    {
        $attempts = $quiz->attempts()->where('status', 'completed')->get();

        if ($attempts->isEmpty()) {
            return [
                'total_attempts' => 0,
                'average_score' => 0,
                'average_percentage' => 0,
                'highest_score' => 0,
                'lowest_score' => 0
            ];
        }

        $scores = $attempts->pluck('score')->toArray();
        $percentages = $attempts->pluck('percentage')->toArray();

        return [
            'total_attempts' => $attempts->count(),
            'average_score' => round(array_sum($scores) / count($scores), 2),
            'average_percentage' => round(array_sum($percentages) / count($percentages), 2),
            'highest_score' => max($scores),
            'lowest_score' => min($scores)
        ];
    }
}
