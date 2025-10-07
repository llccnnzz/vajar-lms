<?php

namespace App\Jobs;

use App\Mail\InactiveTeacherNotificationMail;
use App\Models\Teacher;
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

class SendInactiveTeacherNotificationJob implements ShouldQueue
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

        // Get teachers who haven't logged in for specified days
        $inactiveDate = Carbon::now()->subDays($days);

        $inactiveTeachers = User::role('Guru')->where('last_activity_at', '<', $inactiveDate)->where('is_active', true)->get();

        foreach ($inactiveTeachers as $user) {
            try {
                // Send email notification to inactive teacher
                Mail::to($user->email)->send(new InactiveTeacherNotificationMail($user));
                Log::info("Email sent successfully to: {$user->email}");
            } catch (\Exception $e) {
                Log::error("Failed to send email to {$user->email}: " . $e->getMessage());
            }
        }

        Log::info("Inactive teacher notification job completed. Sent to {$inactiveTeachers->count()} users. (Inactive days: {$days})");
    }
}
