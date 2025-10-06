<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mtvs\EloquentHashids\HasHashid;
use Mtvs\EloquentHashids\HashidRouting;

class VideoCourseDetail extends Model
{
    use HasFactory, HasHashid, HashidRouting;

    protected $guarded = [];
    protected $appends = ['hashid'];

    protected $fillable = [
        'teaching_material_id',
        'title',
        'embedded_video',
        'description',
        'order_index',
        'minimal_minutes'
    ];

    protected $casts = [
        'minimal_minutes' => 'integer'
    ];

    public function teachingMaterial()
    {
        return $this->belongsTo(TeachingMaterial::class);
    }

    public function discussions()
    {
        return $this->hasMany(VideoCourseDiscussion::class);
    }

    /**
     * Calculate progress percentage based on time watched and minimal minutes
     */
    public function calculateProgressPercentage($timeWatchedSeconds)
    {
        if (!$this->minimal_minutes) {
            // If no minimal_minutes set, use 80% completion as default
            return min(100, ($timeWatchedSeconds / 60) * 1.25); // 1.25 = 100/80
        }

        $minimalSeconds = $this->minimal_minutes * 60;
        $percentage = ($timeWatchedSeconds / $minimalSeconds) * 100;

        return min(100, max(0, $percentage));
    }

    /**
     * Check if video is completed based on time watched
     */
    public function isCompleted($timeWatchedSeconds)
    {
        if (!$this->minimal_minutes) {
            // If no minimal_minutes set, consider completed at 80% of estimated time
            $estimatedMinutes = 10; // Default 10 minutes
            return $timeWatchedSeconds >= ($estimatedMinutes * 60 * 0.8);
        }

        return $timeWatchedSeconds >= ($this->minimal_minutes * 60);
    }
}
