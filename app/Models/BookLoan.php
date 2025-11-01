<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mtvs\EloquentHashids\HasHashid;
use Mtvs\EloquentHashids\HashidRouting;
use Carbon\Carbon;
use App\Models\Notification;

class BookLoan extends Model
{
    use HasFactory, HasHashid, HashidRouting;

    protected $fillable = [
        'book_id',
        'student_id',
        'teacher_id',
        'loan_date',
        'due_date',
        'return_date',
        'extension_count',
        'fine_amount',
        'fine_paid_at',
        'status',
        'notes',
        'approved_by',
        'approved_at',
        'rejected_by',
        'rejected_at',
        'rejection_reason'
    ];

    protected $appends = ['hashid'];

    protected $casts = [
        'loan_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
        'extension_count' => 'integer',
        'fine_amount' => 'decimal:2',
        'fine_paid_at' => 'datetime',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime'
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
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

    public function approve($approvedBy)
    {
        if ($this->status !== 'pending') {
            return false;
        }

        $this->status = 'borrowed';
        $this->approved_by = $approvedBy;
        $this->approved_at = now();
        $this->save();

        Notification::create([
            'user_id' => $this->student ? $this->student->user->id : $this->teacher->user->id,
            'name' => 'Peminjaman Buku Disetujui',
            'message' => 'Peminjaman buku ' . $this->book->title . ' oleh ' . ($this->student ? $this->student->user->name : $this->teacher->user->name) . ' telah disetujui',
            'sourceable_type' => BookLoan::class,
            'sourceable_id' => $this->id,
            'path' => route($this->student ? 'student.library.my-loans' : 'teacher.library.my-loans'),
            'is_read' => false,
            'created_at' => now()
        ]);

        // Update book available quantity
        $this->book->decrement('available_quantity');

        return true;
    }

    public function reject($rejectedBy, $reason = null)
    {
        if ($this->status !== 'pending') {
            return false;
        }

        $this->status = 'rejected';
        $this->rejected_by = $rejectedBy;
        $this->rejected_at = now();
        $this->rejection_reason = $reason;
        $this->save();

        Notification::create([
            'user_id' => $this->student ? $this->student->user->id : $this->teacher->user->id,
            'name' => 'Peminjaman Buku Ditolak',
            'message' => 'Peminjaman buku ' . $this->book->title . ' oleh ' . ($this->student ? $this->student->user->name : $this->teacher->user->name) . ' telah ditolak',
            'sourceable_type' => BookLoan::class,
            'sourceable_id' => $this->id,
            'path' => route($this->student ? 'student.library.my-loans' : 'teacher.library.my-loans'),
            'is_read' => false,
            'created_at' => now()
        ]);

        return true;
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }

    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    public function isFinePaid()
    {
        return $this->fine_paid_at !== null;
    }

    public function payFine()
    {
        if ($this->isFinePaid()) {
            return false;
        }

        $this->fine_paid_at = now();
        $this->save();

        return true;
    }

    public function getFineStatus()
    {
        if ($this->fine_amount <= 0) {
            return 'no_fine';
        }

        if ($this->isFinePaid()) {
            return 'paid';
        }

        return 'unpaid';
    }
}
