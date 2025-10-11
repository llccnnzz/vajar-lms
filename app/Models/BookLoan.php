<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mtvs\EloquentHashids\HasHashid;
use Mtvs\EloquentHashids\HashidRouting;
use Carbon\Carbon;

class BookLoan extends Model
{
    use HasFactory, HasHashid, HashidRouting;

    protected $fillable = [
        'book_id',
        'student_id',
        'loan_date',
        'due_date',
        'return_date',
        'extension_count',
        'fine_amount',
        'status',
        'notes'
    ];

    protected $appends = ['hashid'];

    protected $casts = [
        'loan_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
        'extension_count' => 'integer',
        'fine_amount' => 'decimal:2'
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function calculateFine()
    {
        if ($this->status === 'returned') {
            return $this->fine_amount;
        }

        if ($this->isOverdue()) {
            $overdueDays = Carbon::now()->diffInDays($this->due_date);
            $librarySetting = LibrarySetting::first();
            $finePerDay = $librarySetting ? $librarySetting->fine_per_day : 1000;

            return $overdueDays * $finePerDay;
        }

        return 0;
    }

    public function isOverdue()
    {
        return $this->status === 'borrowed' && Carbon::now()->isAfter($this->due_date);
    }

    public function canExtend()
    {
        $librarySetting = LibrarySetting::first();
        $maxExtensions = $librarySetting ? $librarySetting->max_extensions : 1;

        return $this->status === 'borrowed' &&
               $this->extension_count < $maxExtensions &&
               !$this->isOverdue();
    }

    public function extendLoan()
    {
        if (!$this->canExtend()) {
            return false;
        }

        $librarySetting = LibrarySetting::first();
        $loanDurationDays = $librarySetting ? $librarySetting->loan_duration_days : 7;

        $this->due_date = $this->due_date->addDays($loanDurationDays);
        $this->extension_count += 1;
        $this->save();

        return true;
    }
}
