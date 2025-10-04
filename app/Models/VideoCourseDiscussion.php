<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mtvs\EloquentHashids\HasHashid;
use Mtvs\EloquentHashids\HashidRouting;

class VideoCourseDiscussion extends Model
{
    use HasFactory, HasHashid, HashidRouting;

    protected $appends = ['hashid'];

    protected $fillable = [
        'video_course_detail_id',
        'user_id',
        'parent_id',
        'content',
        'is_pinned',
        'is_edited',
        'edited_at'
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
        'is_edited' => 'boolean',
        'edited_at' => 'datetime'
    ];

    /**
     * Get the video course detail that owns the discussion.
     */
    public function videoCourseDetail()
    {
        return $this->belongsTo(VideoCourseDetail::class);
    }

    /**
     * Get the user that owns the discussion.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the parent discussion (for replies).
     */
    public function parent()
    {
        return $this->belongsTo(VideoCourseDiscussion::class, 'parent_id');
    }

    /**
     * Get the replies for this discussion.
     */
    public function replies()
    {
        return $this->hasMany(VideoCourseDiscussion::class, 'parent_id')->orderBy('created_at', 'asc');
    }

    /**
     * Get all discussions for a video (top-level only).
     */
    public static function getDiscussionsForVideo($videoCourseDetailId)
    {
        return self::where('video_course_detail_id', $videoCourseDetailId)
            ->whereNull('parent_id')
            ->with(['user.userable', 'replies.user.userable'])
            ->orderBy('is_pinned', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get user role for display
     */
    public function getUserRole()
    {
        if ($this->user && $this->user->userable) {
            $userable = $this->user->userable;
            if ($userable instanceof \App\Models\Student) {
                return 'Siswa';
            } elseif ($userable instanceof \App\Models\Teacher) {
                return 'Guru';
            }
        }
        return 'User';
    }

    /**
     * Get user name for display
     */
    public function getUserName()
    {
        if ($this->user && $this->user->userable) {
            $userable = $this->user->userable;
            if ($userable instanceof \App\Models\Student) {
                return $userable->name;
            } elseif ($userable instanceof \App\Models\Teacher) {
                return $userable->name;
            }
        }
        return $this->user->name ?? 'Unknown';
    }

    /**
     * Check if user can edit this discussion
     */
    public function canEdit($userId)
    {
        return $this->user_id == $userId;
    }

    /**
     * Check if user can delete this discussion
     */
    public function canDelete($userId, $userRole = null)
    {
        // User can delete their own discussion
        if ($this->user_id == $userId) {
            return true;
        }

        // Teachers can delete any discussion
        if ($userRole === 'Guru' || $userRole === 'Administrator') {
            return true;
        }

        return false;
    }
}
