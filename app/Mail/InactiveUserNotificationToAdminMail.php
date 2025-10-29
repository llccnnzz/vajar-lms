<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InactiveUserNotificationToAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public $inactiveTeachers;
    public $inactiveStudents;
    public $inactiveDays;

    /**
     * Create a new message instance.
     *
     * @param \Illuminate\Database\Eloquent\Collection $inactiveTeachers
     * @param \Illuminate\Database\Eloquent\Collection $inactiveStudents
     * @param int $inactiveDays
     */
    public function __construct($inactiveTeachers, $inactiveStudents, $inactiveDays)
    {
        $this->inactiveTeachers = $inactiveTeachers;
        $this->inactiveStudents = $inactiveStudents;
        $this->inactiveDays = $inactiveDays;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from(config('mail.from.address'), config('mail.from.name'))
                    ->subject("Laporan Pengguna Tidak Aktif - {$this->inactiveDays} Hari")
                    ->view('emails.inactive-user-notification-to-admin')
                    ->with([
                        'inactiveTeachers' => $this->inactiveTeachers,
                        'inactiveStudents' => $this->inactiveStudents,
                        'inactiveDays' => $this->inactiveDays,
                        'totalInactiveUsers' => $this->inactiveTeachers->count() + $this->inactiveStudents->count(),
                        'adminDashboardUrl' => url('/admin/dashboard')
                    ]);
    }
}
