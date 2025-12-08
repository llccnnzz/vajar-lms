<?php

namespace App\Console\Commands;

use App\Jobs\SendOverdueNotificationJob;
use App\Models\BookLoan;
use App\Models\LibrarySetting;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class UpdateOverdueLoans extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'library:update-overdue-loans {--dry-run : Show what would be updated without making changes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update book loan status to overdue for loans that have passed their due date';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting overdue loans detection...');

        // Get library settings
        $librarySetting = LibrarySetting::first();
        $finePerDay = $librarySetting ? $librarySetting->fine_per_day : 1000;

        // Find loans that should be marked as overdue (status = 'borrowed' and past due date)
        $newOverdueLoans = BookLoan::where('status', 'borrowed')
            ->where('due_date', '<', Carbon::now())
            ->with(['book', 'student.user', 'teacher.user'])
            ->get();

        // Find loans that are already overdue and need fine update
        $existingOverdueLoans = BookLoan::where('status', 'overdue')
            ->where('due_date', '<', Carbon::now())
            ->with(['book', 'student.user', 'teacher.user'])
            ->get();

        // Combine both collections
        $overdueLoans = $newOverdueLoans->concat($existingOverdueLoans);

        if ($overdueLoans->isEmpty()) {
            $this->info('No overdue loans found.');
            return 0;
        }

        $this->info("Found {$overdueLoans->count()} overdue loans ({$newOverdueLoans->count()} new, {$existingOverdueLoans->count()} existing).");

        if ($this->option('dry-run')) {
            $this->warn('DRY RUN MODE - No changes will be made');
            $this->table(
                ['Borrower', 'Type', 'Book', 'Due Date', 'Days Overdue', 'Calculated Fine'],
                $overdueLoans->map(function ($loan) use ($finePerDay) {
                    $overdueDays = Carbon::now()->diffInDays($loan->due_date);
                    $calculatedFine = $overdueDays * $finePerDay;

                    $borrowerName = '';
                    $borrowerType = '';

                    if ($loan->student) {
                        $borrowerName = $loan->student->user->name;
                        $borrowerType = 'Siswa';
                    } elseif ($loan->teacher) {
                        $borrowerName = $loan->teacher->user->name;
                        $borrowerType = 'Guru';
                    }

                    return [
                        $borrowerName,
                        $borrowerType,
                        $loan->book->title,
                        $loan->due_date->format('d/m/Y'),
                        $overdueDays,
                        'Rp ' . number_format($calculatedFine, 0, ',', '.')
                    ];
                })
            );
            return 0;
        }

        $updatedCount = 0;
        $totalFine = 0;

        foreach ($overdueLoans as $loan) {
            try {
                // Calculate overdue days and fine
                $overdueDays = Carbon::now()->diffInDays($loan->due_date);
                $calculatedFine = $overdueDays * $finePerDay;

                $wasNewOverdue = $loan->status === 'borrowed';
                $fineIncreased = $loan->fine_amount < $calculatedFine;

                // Update loan status (only if it's new overdue)
                if ($wasNewOverdue) {
                    $loan->status = 'overdue';
                }

                // Always update fine amount (in case it increased)
                $loan->fine_amount = $calculatedFine;
                $loan->save();

                $updatedCount++;
                $totalFine += $calculatedFine;

                // Dispatch notification job only for new overdue loans
                if ($wasNewOverdue) {
                    // SendOverdueNotificationJob::dispatch($loan);
                }

                // Get borrower info
                $borrowerName = '';
                $borrowerType = '';
                $borrowerId = null;

                if ($loan->student) {
                    $borrowerName = $loan->student->user->name;
                    $borrowerType = 'Siswa';
                    $borrowerId = $loan->student_id;
                } elseif ($loan->teacher) {
                    $borrowerName = $loan->teacher->user->name;
                    $borrowerType = 'Guru';
                    $borrowerId = $loan->teacher_id;
                }

                // Log the update
                $action = $wasNewOverdue ? 'marked as overdue' : 'fine updated';
                Log::info("Book loan {$action}", [
                    'loan_id' => $loan->id,
                    'student_id' => $loan->student_id,
                    'teacher_id' => $loan->teacher_id,
                    'borrower_type' => $borrowerType,
                    'book_id' => $loan->book_id,
                    'due_date' => $loan->due_date,
                    'overdue_days' => $overdueDays,
                    'fine_amount' => $calculatedFine,
                    'was_new_overdue' => $wasNewOverdue,
                    'fine_increased' => $fineIncreased
                ]);

                $statusIcon = $wasNewOverdue ? '🆕' : ($fineIncreased ? '💰' : '✓');
                $this->line("{$statusIcon} Updated: {$borrowerName} ({$borrowerType}) - {$loan->book->title} (Fine: Rp " . number_format($calculatedFine, 0, ',', '.') . ")");

            } catch (\Exception $e) {
                $this->error("Failed to update loan ID {$loan->id}: " . $e->getMessage());
                Log::error("Failed to update overdue loan", [
                    'loan_id' => $loan->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        $this->info("Successfully updated {$updatedCount} overdue loans.");
        $this->info("Total fine amount: Rp " . number_format($totalFine, 0, ',', '.'));

        // Log summary
        Log::info("Overdue loans update completed", [
            'updated_count' => $updatedCount,
            'total_fine' => $totalFine,
            'executed_at' => Carbon::now()
        ]);

        return 0;
    }
}
