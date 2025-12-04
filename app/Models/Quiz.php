<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mtvs\EloquentHashids\HasHashid;
use Mtvs\EloquentHashids\HashidRouting;

class Quiz extends Model
{
    use HasFactory, HasHashid, HashidRouting;

    protected $guarded = [];
    protected $appends = ['hashid'];
    protected $hashidsConnection = 'quiz';

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean',
        'show_result' => 'boolean',
    ];

    public function getQuizTypeLabel()
    {
        $labels = [
            'regular' => 'Quiz Reguler',
            'semester' => 'Penilaian Semester',
        ];

        return $labels[$this->quiz_type] ?? 'Quiz Reguler';
    }

    public function isSemesterExam()
    {
        return $this->quiz_type === 'semester';
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function questions()
    {
        return $this->hasMany(QuizQuestion::class)->orderBy('order_index');
    }

    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function getRouteKeyName()
    {
        return 'hashid';
    }

    /**
     * Recalculate scores for all attempts of this quiz
     *
     * @return int Number of attempts updated
     */
    public function recalculateAllScores()
    {
        $gradingService = app(\App\Services\QuizGradingService::class);
        return $gradingService->gradeQuiz($this);
    }

    /**
     * Get grading statistics for this quiz
     *
     * @return array
     */
    public function getGradingStats()
    {
        $gradingService = app(\App\Services\QuizGradingService::class);
        return $gradingService->getQuizGradingStats($this);
    }
}
