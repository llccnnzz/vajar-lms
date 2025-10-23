<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mtvs\EloquentHashids\HasHashid;
use Mtvs\EloquentHashids\HashidRouting;

class QuizAttempt extends Model
{
    use HasFactory, HasHashid, HashidRouting;

    protected $guarded = [];
    protected $appends = ['hashid'];

    protected $casts = [
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
        'score' => 'decimal:2',
        'total_points' => 'decimal:2',
        'percentage' => 'decimal:2',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function answers()
    {
        return $this->hasMany(QuizAnswer::class, 'attempt_id');
    }

    public function calculateScore()
    {
        $totalPoints = $this->quiz->questions()->sum('points');
        $earnedPoints = $this->answers()->sum('points_earned');
        $percentage = $totalPoints > 0 ? ($earnedPoints / $totalPoints) * 100 : 0;

        $this->update([
            'score' => $earnedPoints,
            'total_points' => $totalPoints,
            'percentage' => $percentage,
        ]);

        return $this;
    }

    /**
     * Recalculate score using the centralized grading service
     *
     * @return QuizAttempt
     */
    public function recalculateScore()
    {
        $gradingService = app(\App\Services\QuizGradingService::class);
        return $gradingService->gradeQuizAttempt($this);
    }

    /**
     * Mark attempt as completed and calculate score
     *
     * @return QuizAttempt
     */
    public function markAsCompleted()
    {
        $this->update([
            'status' => 'completed',
            'submitted_at' => now()
        ]);

        return $this->recalculateScore();
    }
}
