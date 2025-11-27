<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mtvs\EloquentHashids\HasHashid;
use Mtvs\EloquentHashids\HashidRouting;
use Carbon\Carbon;

class EbookAccess extends Model
{
    use HasFactory, HasHashid, HashidRouting;

    protected $fillable = [
        'ebook_id',
        'student_id',
        'teacher_id',
        'access_date',
        'expiry_date',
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
        'access_date' => 'date',
        'expiry_date' => 'date',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime'
    ];

    // Relationships
    public function ebook()
    {
        return $this->belongsTo(Ebook::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejectedBy()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    // Status Check Methods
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

    public function isExpired()
    {
        return $this->status === 'expired' || ($this->isApproved() && Carbon::now()->isAfter($this->expiry_date));
    }

    public function isActive()
    {
        return $this->isApproved() && !$this->isExpired();
    }

    // Action Methods
    public function approve($approvedBy)
    {
        if ($this->status !== 'pending') {
            return false;
        }

        $this->status = 'approved';
        $this->approved_by = $approvedBy;
        $this->approved_at = now();
        $this->save();

        // Create notification
        Notification::create([
            'user_id' => $this->student ? $this->student->user->id : $this->teacher->user->id,
            'name' => 'Akses E-Book Disetujui',
            'message' => 'Akses e-book ' . $this->ebook->title . ' telah disetujui sampai ' . $this->expiry_date->format('d/m/Y'),
            'sourceable_type' => EbookAccess::class,
            'sourceable_id' => $this->id,
            'path' => route($this->student ? 'student.ebook.my-access' : 'teacher.ebook.my-access'),
            'is_read' => false,
            'created_at' => now()
        ]);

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

        // Create notification
        Notification::create([
            'user_id' => $this->student ? $this->student->user->id : $this->teacher->user->id,
            'name' => 'Akses E-Book Ditolak',
            'message' => 'Akses e-book ' . $this->ebook->title . ' telah ditolak. Alasan: ' . ($reason ?? 'Tidak ada alasan'),
            'sourceable_type' => EbookAccess::class,
            'sourceable_id' => $this->id,
            'path' => route($this->student ? 'student.ebook.my-access' : 'teacher.ebook.my-access'),
            'is_read' => false,
            'created_at' => now()
        ]);

        return true;
    }

    // Check if user can access the ebook
    public function canAccess()
    {
        return $this->isActive() && Carbon::now()->between($this->access_date, $this->expiry_date);
    }

    // Get user (student or teacher)
    public function getUser()
    {
        return $this->student ? $this->student->user : ($this->teacher ? $this->teacher->user : null);
    }

    // Get borrower type
    public function getBorrowerType()
    {
        if ($this->student_id) {
            return 'student';
        } else if ($this->teacher_id) {
            return 'teacher';
        }
        return null;
    }

    // Get borrower name
    public function getBorrowerName()
    {
        if ($this->student) {
            return $this->student->user->name;
        } else if ($this->teacher) {
            return $this->teacher->user->name;
        }
        return '-';
    }

    // Get status badge color
    public function getStatusBadge()
    {
        switch ($this->status) {
            case 'pending':
                return '<span class="badge bg-warning">Menunggu</span>';
            case 'approved':
                return $this->isExpired() 
                    ? '<span class="badge bg-secondary">Expired</span>' 
                    : '<span class="badge bg-success">Aktif</span>';
            case 'rejected':
                return '<span class="badge bg-danger">Ditolak</span>';
            case 'expired':
                return '<span class="badge bg-secondary">Expired</span>';
            default:
                return '<span class="badge bg-secondary">' . ucfirst($this->status) . '</span>';
        }
    }
}
