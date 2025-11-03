<?php

namespace App\Jobs;

use App\Mail\InactiveUserNotificationToAdminMail;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SendInactiveUserNotificationToAdminJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // Get inactive days setting from database
        $inactiveDays = Setting::where('options', 'teacher_inactive_days')->first();
        $days = $inactiveDays ? (int)$inactiveDays->value : 5; // Default to 5 days if setting not found

        // Get inactive date
        $inactiveDate = Carbon::now()->subDays($days);

        Log::info("Inactive date: {$inactiveDate}");

        // Get inactive teachers
        $inactiveTeachers = User::role('Guru')
            ->where('last_activity_at', '<', $inactiveDate)
            ->where('is_active', true)
            ->get();

        // Get inactive students
        $inactiveStudents = User::role('Siswa')
            ->where('last_activity_at', '<', $inactiveDate)
            ->where('is_active', true)
            ->get();

        // Only send notification if there are inactive users
        if ($inactiveTeachers->count() > 0 || $inactiveStudents->count() > 0) {
            try {
                // Send email notification to admin
                $superAdminEmail = config('mail.admin_email', config('mail.from.address'));
                $adminEmail = User::role('Administrator')->first()->email;

                $mail = Mail::to($superAdminEmail);

                if ($adminEmail) {
                    $mail->cc($adminEmail);
                }

                $mail->send(new InactiveUserNotificationToAdminMail($inactiveTeachers, $inactiveStudents, $days));

                Log::info("Inactive user notification sent to admin: {$superAdminEmail} and admin: {$adminEmail}. Teachers: {$inactiveTeachers->count()}, Students: {$inactiveStudents->count()}");
            } catch (\Exception $e) {
                Log::error("Failed to send inactive user notification to admin: " . $e->getMessage());
            }
        } else {
            Log::info("No inactive users found. No notification sent to admin.");
        }

        Log::info("Inactive user notification job completed. (Inactive days: {$days})");
    }
}
