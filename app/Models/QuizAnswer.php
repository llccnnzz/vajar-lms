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
        'is_correct' => 'boolean',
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
