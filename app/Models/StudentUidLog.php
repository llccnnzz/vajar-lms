<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentUidLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'updated_by',
        'old_uid',
        'new_uid',
        'action',
        'ip_address',
        'user_agent',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
