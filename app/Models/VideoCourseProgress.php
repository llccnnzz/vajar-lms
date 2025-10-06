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
        'is_watched',
        'watched_at'
    ];

    protected $casts = [
        'is_watched' => 'boolean',
        'watched_at' => 'datetime'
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
     * Mark a video as watched
     */
    public static function markAsWatched($studentId, $videoCourseDetailId, $teachingMaterialId)
    {
        $progress = self::updateOrCreate(
            [
                'student_id' => $studentId,
                'video_course_detail_id' => $videoCourseDetailId,
                'teaching_material_id' => $teachingMaterialId
            ],
            [
                'is_watched' => true,
                'watched_at' => now()
            ]
        );

        return $progress;
    }

    /**
     * Get overall progress for a teaching material
     * Progress = (watched videos / total videos) * 100
     */
    public static function getOverallProgress($studentId, $teachingMaterialId)
    {
        $totalVideos = VideoCourseDetail::where('teaching_material_id', $teachingMaterialId)->count();
        $watchedVideos = self::where('student_id', $studentId)
            ->where('teaching_material_id', $teachingMaterialId)
            ->where('is_watched', true)
            ->count();

        if ($totalVideos == 0) {
            return 0;
        }

        return round(($watchedVideos / $totalVideos) * 100, 2);
    }
}
