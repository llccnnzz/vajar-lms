<?php

namespace App\Mail;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InactiveTeacherNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;

    /**
     * Create a new message instance.
     *
     * @param Teacher $teacher
     */
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        // Get inactive days setting from database
        $inactiveDays = \App\Models\Setting::where('options', 'teacher_inactive_days')->first();
        $days = $inactiveDays ? (int)$inactiveDays->value : 5;

        return $this->from(config('mail.from.address'), config('mail.from.name'))
                    ->subject("Pengingat: Anda Belum Login Selama {$days} Hari")
                    ->view('emails.inactive-teacher-notification')
                    ->with([
                        'user' => $this->user,
                        'userName' => $this->user->name,
                        'lastActivityAt' => $this->user->last_activity_at,
                        'inactiveDays' => $days,
                        'loginUrl' => url('/login')
                    ]);
    }
}
