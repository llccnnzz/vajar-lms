<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\EbookLoan;
use Carbon\Carbon;

class ExpireEbooks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ebooks:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically expire ebook loans that have passed their expiration date';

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
        $this->info('Checking for expired ebook loans...');

        // Find all active loans that have expired
        $expiredLoans = EbookLoan::where('status', 'active')
            ->where('expired_at', '<=', Carbon::now())
            ->get();

        $count = $expiredLoans->count();

        if ($count === 0) {
            $this->info('No expired ebook loans found.');
            return 0;
        }

        // Update status to expired
        foreach ($expiredLoans as $loan) {
            $loan->status = 'expired';
            $loan->save();

            $this->line("Expired: {$loan->ebook->title} - Borrower: {$loan->getBorrowerName()}");

            // Optional: Send notification to user
            // Uncomment if you want to notify users
            /*
            \App\Models\Notification::create([
                'user_id' => $loan->student_id ? $loan->student->user_id : $loan->teacher->user_id,
                'name' => 'E-Book Access Expired',
                'message' => "Akses e-book '{$loan->ebook->title}' telah berakhir.",
                'path' => $loan->student_id ? route('student.ebook.my-ebooks') : route('teacher.ebook.my-ebooks'),
            ]);
            */
        }

        $this->info("Successfully expired {$count} ebook loan(s).");

        return 0;
    }
}
