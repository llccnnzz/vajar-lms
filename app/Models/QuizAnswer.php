<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mtvs\EloquentHashids\HasHashid;
use Mtvs\EloquentHashids\HashidRouting;

class QuizAnswer extends Model
{
    use HasFactory, HasHashid, HashidRouting;

    protected $guarded = [];
    protected $appends = ['hashid'];

    protected $casts = [
        'points_earned' => 'decimal:2',
        // Note: is_correct is NOT cast to boolean to allow null values for ungraded essay questions
        'selected_option_ids' => 'array',
    ];

    public function attempt()
    {
        return $this->belongsTo(QuizAttempt::class, 'attempt_id');
    }

    public function question()
    {
        return $this->belongsTo(QuizQuestion::class);
    }

    public function selectedOption()
    {
        return $this->belongsTo(QuizQuestionOption::class, 'selected_option_id');
    }

    public function calculatePoints()
    {
        $points = 0;
        $isCorrect = false;

        // Load the question with its options
        $this->load(['question.options', 'selectedOption']);

        if ($this->question->question_type === 'multiple_choice' || $this->question->question_type === 'true_false') {
            if ($this->selectedOption && $this->selectedOption->is_correct) {
                $points = $this->question->points;
                $isCorrect = true;
            }
        } elseif ($this->question->question_type === 'multiple_select') {
            // Get all correct option IDs
            $correctOptionIds = $this->question->options()
                ->where('is_correct', true)
                ->pluck('id')
                ->toArray();

            // Get selected option IDs - handle both array and JSON string
            $selectedIds = $this->selected_option_ids ?? [];

            // If it's a JSON string, decode it to array
            if (is_string($selectedIds)) {
                $selectedIds = json_decode($selectedIds, true) ?? [];
            }

            // Ensure it's an array
            if (!is_array($selectedIds)) {
                $selectedIds = [];
            }

            // Check if all selected options are correct and all correct options are selected
            sort($correctOptionIds);
            sort($selectedIds);

            if ($correctOptionIds === $selectedIds) {
                // Perfect answer - all correct options selected, no incorrect options
                $points = $this->question->points;
                $isCorrect = true;
            } else {
                // Partial scoring: (correct selections / total correct options) * points
                // Count how many correct options were selected by student
                $correctSelections = count(array_intersect($selectedIds, $correctOptionIds));
                $totalCorrectOptions = count($correctOptionIds);

                // Calculate points based on ratio of correct selections
                if ($totalCorrectOptions > 0) {
                    $ratio = $correctSelections / $totalCorrectOptions;
                    $points = round($ratio * $this->question->points, 2);
                    $isCorrect = $ratio == 1; // Only consider fully correct if all correct options selected
                }
            }
        } elseif ($this->question->question_type === 'essay') {
            // For essay questions, points need to be manually assigned by teacher
            $points = $this->points_earned ?? 0;
            $isCorrect = $points > 0;
        }

        $this->update([
            'points_earned' => $points,
            'is_correct' => $isCorrect,
        ]);

        return $this;
    }
}
