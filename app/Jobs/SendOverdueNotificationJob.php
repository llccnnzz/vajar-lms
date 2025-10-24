<?php

namespace App\Jobs;

use App\Models\BookLoan;
use App\Models\LibrarySetting;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendOverdueNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $bookLoan;

    /**
     * Create a new job instance.
     *
     * @param BookLoan $bookLoan
     */
    public function __construct(BookLoan $bookLoan)
    {
        $this->bookLoan = $bookLoan;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            $loan = $this->bookLoan->load(['book', 'student.user']);

            if (!$loan->student || !$loan->student->user) {
                Log::warning("Cannot send overdue notification: Student or user not found", [
                    'loan_id' => $loan->id
                ]);
                return;
            }

            $overdueDays = Carbon::now()->diffInDays($loan->due_date);
            $librarySetting = LibrarySetting::first();
            $finePerDay = $librarySetting ? $librarySetting->fine_per_day : 1000;
            $totalFine = $overdueDays * $finePerDay;

            // Prepare email data
            $emailData = [
                'student_name' => $loan->student->user->name,
                'book_title' => $loan->book->title,
                'book_author' => $loan->book->author,
                'due_date' => $loan->due_date->format('d/m/Y'),
                'overdue_days' => $overdueDays,
                'fine_per_day' => $finePerDay,
                'total_fine' => $totalFine,
                'loan_date' => $loan->loan_date->format('d/m/Y'),
                'book_isbn' => $loan->book->isbn ?? 'N/A'
            ];

            // Send email notification
            Mail::send('emails.overdue-notification', $emailData, function ($message) use ($loan) {
                $message->to($loan->student->user->email, $loan->student->user->name)
                        ->subject('Peringatan: Buku Terlambat Dikembalikan - ' . $loan->book->title);
            });

            Log::info("Overdue notification sent successfully", [
                'loan_id' => $loan->id,
                'student_email' => $loan->student->user->email,
                'book_title' => $loan->book->title,
                'overdue_days' => $overdueDays
            ]);

        } catch (\Exception $e) {
            Log::error("Failed to send overdue notification", [
                'loan_id' => $this->bookLoan->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Re-throw the exception to mark the job as failed
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     *
     * @param \Exception $exception
     * @return void
     */
    public function failed(\Exception $exception)
    {
        Log::error("Overdue notification job failed permanently", [
            'loan_id' => $this->bookLoan->id,
            'error' => $exception->getMessage()
        ]);
    }
}
