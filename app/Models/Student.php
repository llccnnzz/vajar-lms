<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Mtvs\EloquentHashids\HasHashid;
use Mtvs\EloquentHashids\HashidRouting;

class Student extends Model
{
    use HasFactory, HasHashid, HashidRouting, SoftDeletes;
    protected $guarded = [];
    protected $appends = ['hashid'];

    protected static function boot()
    {
        parent::boot();

        static::updating(function ($student) {
            if (!$student->isDirty('uid')) return;

            $oldUid = $student->getOriginal('uid');
            $newUid = $student->uid;

            if ($oldUid === $newUid) return;

            $action = match (true) {
                !$oldUid &&  $newUid => 'create',
                $oldUid && !$newUid => 'delete',
                default               => 'update',
            };

            self::logUidChange($student, $oldUid, $newUid, $action);
        });
    }

    private static function logUidChange($student, ?string $oldUid, ?string $newUid, string $action)
    {
        StudentUidLog::create([
            'student_id' => $student->id,
            'updated_by' => auth()->id(),
            'old_uid' => $oldUid,
            'new_uid' => $newUid,
            'action' => $action,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function studentClass()
    {
        return $this->hasMany(StudentClass::class);
    }

    public function classForStudyYear(?int $studyYearId)
    {
        if (! $studyYearId) {
            return null;
        }

        return $this->studentClass()
            ->where('study_year_id', $studyYearId)
            ->latest('id')
            ->first();
    }

    public function major()
    {
        return $this->belongsTo(Major::class);
    }

    public function studentIncident()
    {
        return $this->hasMany(StudentIncident::class);
    }

    public function semesterAssessment()
    {
        return $this->hasMany(SemesterAssessment::class);
    }

    public function quizAssessment()
    {
        return $this->hasMany(QuizAssessment::class);
    }

    public function skillAssessment()
    {
        return $this->hasMany(SkillAssessment::class);
    }

    public function knowledgeAssessment()
    {
        return $this->hasMany(KnowledgeAssessment::class);
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    public function videoCourseProgress()
    {
        return $this->hasMany(VideoCourseProgress::class);
    }

    public function user()
    {
        return $this->morphOne(User::class, 'userable');
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }
}
