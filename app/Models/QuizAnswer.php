<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizAnswer extends Model
{
    use HasFactory;

    protected $guarded = [];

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

        if ($this->question->question_type === 'multiple_choice' || $this->question->question_type === 'true_false') {
            if ($this->selectedOption && $this->selectedOption->is_correct) {
                $points = $this->question->points;
                $this->is_correct = true;
            }
        } elseif ($this->question->question_type === 'essay') {
            // For essay questions, points need to be manually assigned by teacher
            $points = $this->points_earned ?? 0;
        }

        $this->update([
            'points_earned' => $points,
            'is_correct' => $points > 0,
        ]);

        return $this;
    }
}
