<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EbookSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_access_duration_days',
        'teacher_access_duration_days',
        'max_ebooks_per_student',
        'max_ebooks_per_teacher',
        'max_file_size_mb'
    ];

    protected $casts = [
        'student_access_duration_days' => 'integer',
        'teacher_access_duration_days' => 'integer',
        'max_ebooks_per_student' => 'integer',
        'max_ebooks_per_teacher' => 'integer',
        'max_file_size_mb' => 'decimal:2'
    ];
}
