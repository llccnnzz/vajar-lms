<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LibrarySetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_duration_days',
        'teacher_loan_duration_days',
        'max_books_per_student',
        'max_books_per_teacher',
        'max_extensions',
        'fine_per_day'
    ];

    protected $casts = [
        'loan_duration_days' => 'integer',
        'teacher_loan_duration_days' => 'integer',
        'max_books_per_student' => 'integer',
        'max_books_per_teacher' => 'integer',
        'max_extensions' => 'integer',
        'fine_per_day' => 'decimal:2'
    ];
}
