<?php

namespace App\Console\Commands;

use App\Models\BookLoan;
use App\Models\LibrarySetting;
use Carbon\Carbon;
use Illuminate\Console\Command;

class TestOverdueDetection extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'library:test-overdue-detection';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test overdue detection system with sample data';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Testing Overdue Detection System...');
        $this->newLine();

        // Test 1: Check current overdue loans
        $this->info('1. Checking current overdue loans...');
        $overdueLoans = BookLoan::where('status', 'overdue')->count();
        $this->line("   Current overdue loans: {$overdueLoans}");

        // Test 2: Check loans that should be overdue
        $this->info('2. Checking loans that should be overdue...');
        $shouldBeOverdue = BookLoan::where('status', 'borrowed')
            ->where('due_date', '<', Carbon::now())
            ->count();
        $this->line("   Loans that should be overdue: {$shouldBeOverdue}");

        // Test 3: Check library settings
        $this->info('3. Checking library settings...');
        $librarySetting = LibrarySetting::first();
        if ($librarySetting) {
            $this->line("   Loan duration: {$librarySetting->loan_duration_days} days");
            $this->line("   Max books per student: {$librarySetting->max_books_per_student}");
            $this->line("   Max extensions: {$librarySetting->max_extensions}");
            $this->line("   Fine per day: Rp " . number_format($librarySetting->fine_per_day, 0, ',', '.'));
        } else {
            $this->warn("   No library settings found!");
        }

        // Test 4: Check recent loans
        $this->info('4. Checking recent loans...');
        $recentLoans = BookLoan::with(['book', 'student.user'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        if ($recentLoans->count() > 0) {
            $this->table(
                ['Student', 'Book', 'Status', 'Due Date', 'Is Overdue'],
                $recentLoans->map(function ($loan) {
                    return [
                        $loan->student->user->name ?? 'N/A',
                        $loan->book->title ?? 'N/A',
                        $loan->status,
                        $loan->due_date->format('d/m/Y'),
                        $loan->isOverdue() ? 'YES' : 'NO'
                    ];
                })
            );
        } else {
            $this->warn("   No loans found!");
        }

        // Test 5: Test isOverdue method
        $this->info('5. Testing isOverdue() method...');
        $testLoans = BookLoan::where('status', 'borrowed')->limit(3)->get();

        foreach ($testLoans as $loan) {
            $isOverdue = $loan->isOverdue();
            $dueDate = $loan->due_date->format('d/m/Y');
            $status = $isOverdue ? 'OVERDUE' : 'ON TIME';
            $this->line("   Loan ID {$loan->id}: Due {$dueDate} - {$status}");
        }

        $this->newLine();
        $this->info('Overdue detection test completed!');

        return 0;
    }
}
