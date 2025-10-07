<?php

namespace App\Console\Commands;

use App\Jobs\SendInactiveTeacherNotificationJob;
use Illuminate\Console\Command;

class SendInactiveTeacherNotificationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'teachers:send-inactive-notification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email notification to teachers who have not logged in for 5 days';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting to send inactive teacher notifications...');

        // Dispatch the job
        SendInactiveTeacherNotificationJob::dispatch();

        $this->info('Inactive teacher notification job has been dispatched successfully.');

        return 0;
    }
}
