<?php

namespace App\Console\Commands;

use App\Jobs\SendInactiveUserNotificationToAdminJob;
use Illuminate\Console\Command;

class SendInactiveUserNotificationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:send-inactive-notification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email notification to admin about inactive teachers and students';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting to send inactive user notification to admin...');

        // Dispatch the job
        SendInactiveUserNotificationToAdminJob::dispatch();

        $this->info('Inactive user notification job has been dispatched successfully.');

        return 0;
    }
}
