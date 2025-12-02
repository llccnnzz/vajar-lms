<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // Send inactive user notification to admin daily at 9:00 AM
        $schedule->command('users:send-inactive-notification')
                 ->dailyAt('09:00')
                 ->timezone('Asia/Jakarta');

        // Update overdue book loans daily at 00:01 AM
        $schedule->command('library:update-overdue-loans')
                 ->dailyAt('00:01')
                 ->timezone('Asia/Jakarta')
                 ->withoutOverlapping()
                 ->runInBackground();

        // Auto-expire ebook loans every hour
        $schedule->command('ebooks:expire')
                 ->hourly()
                 ->timezone('Asia/Jakarta')
                 ->withoutOverlapping()
                 ->runInBackground();

        // Cleanup old expired and rejected ebook access daily at 02:00 AM
        $schedule->command('ebooks:cleanup --days=30')
                 ->dailyAt('02:00')
                 ->timezone('Asia/Jakarta')
                 ->withoutOverlapping()
                 ->runInBackground();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
