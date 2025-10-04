<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mtvs\EloquentHashids\HasHashid;
use Mtvs\EloquentHashids\HashidRouting;


class VideoCourseProgress extends Model
{
    use HasFactory, HasHashid, HashidRouting;

    protected $appends = ['hashid'];

    protected $fillable = [
        'student_id',
        'video_course_detail_id',
        'teaching_material_id',
        'is_completed',
        'time_watched_seconds',
        'total_duration_seconds',
        'progress_percentage',
        'started_at',
        'completed_at',
        'last_watched_at'
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'last_watched_at' => 'datetime',
        'progress_percentage' => 'decimal:2'
    ];

    /**
     * Get the student that owns the progress.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the video course detail that owns the progress.
     */
    public function videoCourseDetail()
    {
        return $this->belongsTo(VideoCourseDetail::class);
    }

    /**
     * Get the teaching material that owns the progress.
     */
    public function teachingMaterial()
    {
        return $this->belongsTo(TeachingMaterial::class);
    }

    /**
     * Update progress for a video
     */
    public static function updateProgress($studentId, $videoCourseDetailId, $teachingMaterialId, $timeWatched, $totalDuration = null)
    {
        $progress = self::firstOrCreate([
            'student_id' => $studentId,
            'video_course_detail_id' => $videoCourseDetailId,
            'teaching_material_id' => $teachingMaterialId
        ]);

        // Update time watched
        $progress->time_watched_seconds = $timeWatched;
        $progress->last_watched_at = now();

        // Set started_at if not set
        if (!$progress->started_at) {
            $progress->started_at = now();
        }

        // Get video course detail to check minimal_minutes
        $videoCourseDetail = VideoCourseDetail::find($videoCourseDetailId);

        if ($videoCourseDetail) {
            // Calculate progress percentage using VideoCourseDetail method
            $progress->progress_percentage = $videoCourseDetail->calculateProgressPercentage($timeWatched);

            // Check if video is completed using VideoCourseDetail method
            $progress->is_completed = $videoCourseDetail->isCompleted($timeWatched);

            if ($progress->is_completed && !$progress->completed_at) {
                $progress->completed_at = now();
            }
        } else {
            // Fallback to old calculation if video course detail not found
            if ($totalDuration && $totalDuration > 0) {
                $progress->total_duration_seconds = $totalDuration;
                $progress->progress_percentage = min(100, ($timeWatched / $totalDuration) * 100);

                // Mark as completed if watched more than 90% of the video
                if ($progress->progress_percentage >= 90) {
                    $progress->is_completed = true;
                    $progress->completed_at = now();
                }
            }
        }

        $progress->save();
        return $progress;
    }

    /**
     * Get overall progress for a teaching material
     */
    public static function getOverallProgress($studentId, $teachingMaterialId)
    {
        $totalVideos = VideoCourseDetail::where('teaching_material_id', $teachingMaterialId)->count();
        $completedVideos = self::where('student_id', $studentId)
            ->where('teaching_material_id', $teachingMaterialId)
            ->where('is_completed', true)
            ->count();

        if ($totalVideos == 0) {
            return 0;
        }

        return round(($completedVideos / $totalVideos) * 100, 2);
    }
}
