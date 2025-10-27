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
        // Send inactive teacher notification daily at 9:00 AM
        $schedule->command('teachers:send-inactive-notification')
                 ->dailyAt('09:00')
                 ->timezone('Asia/Jakarta');

        // Update overdue book loans daily at 00:01 AM
        $schedule->command('library:update-overdue-loans')
                 ->dailyAt('00:01')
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
