<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SendTeacherReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminder:inactive-teacher';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminder to inactive teacher. (You can run this command every minutes using cron job)';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $teachers = User::role('Guru')->where('is_active', true)->get();

        // TODO: Implement sendReminder method on User model
        // foreach ($teachers as $teacher) {
        //     $teacher->sendReminder();
        // }

        $this->info('Found ' . $teachers->count() . ' active teachers.');
        return 0;
    }
}
