<?php

namespace App\Observers;

use App\Models\Student;
use App\Models\StudentUidLog;

class StudentObserver
{
    public function created(Student $student)
    {
        if (!empty($student->uid)) {
            $this->logUidChange($student, null, $student->uid, 'create');
        }
    }

    public function updated(Student $student)
    {
        if ($student->isDirty('uid') || $student->wasChanged('uid')) {
            $oldUid = $student->getOriginal('uid');
            $newUid = $student->uid;
            
            if ($oldUid !== $newUid) {
                $action = 'update';
                if (empty($oldUid) && !empty($newUid)) {
                    $action = 'create';
                } elseif (!empty($oldUid) && empty($newUid)) {
                    $action = 'delete';
                }
                
                $this->logUidChange($student, $oldUid, $newUid, $action);
            }
        }
    }

    public function deleted(Student $student)
    {
        //
    }

    public function restored(Student $student)
    {
        //
    }

    public function forceDeleted(Student $student)
    {
        //
    }

    private function logUidChange(Student $student, ?string $oldUid, ?string $newUid, string $action)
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
}
