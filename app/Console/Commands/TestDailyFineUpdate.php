<?php

namespace App\Console\Commands;

use App\Models\BookLoan;
use App\Models\LibrarySetting;
use Carbon\Carbon;
use Illuminate\Console\Command;

class TestDailyFineUpdate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'library:test-daily-fine-update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test daily fine update system';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Testing Daily Fine Update System...');
        $this->newLine();

        // Get library settings
        $librarySetting = LibrarySetting::first();
        $finePerDay = $librarySetting ? $librarySetting->fine_per_day : 1000;

        // Test 1: Check current overdue loans
        $this->info('1. Current Overdue Loans:');
        $overdueLoans = BookLoan::where('status', 'overdue')
            ->with(['book', 'student.user'])
            ->get();

        if ($overdueLoans->count() > 0) {
            $this->table(
                ['Student', 'Book', 'Due Date', 'Days Overdue', 'Current Fine', 'Should Be Fine'],
                $overdueLoans->map(function ($loan) use ($finePerDay) {
                    $overdueDays = Carbon::now()->diffInDays($loan->due_date);
                    $shouldBeFine = $overdueDays * $finePerDay;

                    return [
                        $loan->student->user->name ?? 'N/A',
                        $loan->book->title ?? 'N/A',
                        $loan->due_date->format('d/m/Y'),
                        $overdueDays,
                        'Rp ' . number_format($loan->fine_amount, 0, ',', '.'),
                        'Rp ' . number_format($shouldBeFine, 0, ',', '.')
                    ];
                })
            );

            // Check if fines need updating
            $needsUpdate = $overdueLoans->filter(function ($loan) use ($finePerDay) {
                $overdueDays = Carbon::now()->diffInDays($loan->due_date);
                $shouldBeFine = $overdueDays * $finePerDay;
                return $loan->fine_amount < $shouldBeFine;
            });

            if ($needsUpdate->count() > 0) {
                $this->warn("⚠️  {$needsUpdate->count()} loans need fine updates!");
            } else {
                $this->info("✅ All fines are up to date!");
            }
        } else {
            $this->warn("No overdue loans found.");
        }

        // Test 2: Simulate daily fine calculation
        $this->newLine();
        $this->info('2. Simulating Daily Fine Calculation:');

        $testLoans = BookLoan::where('status', 'overdue')
            ->where('due_date', '<', Carbon::now())
            ->limit(3)
            ->get();

        foreach ($testLoans as $loan) {
            $overdueDays = Carbon::now()->diffInDays($loan->due_date);
            $currentFine = $loan->fine_amount;
            $newFine = $overdueDays * $finePerDay;
            $difference = $newFine - $currentFine;

            $this->line("📚 {$loan->book->title} ({$loan->student->user->name}):");
            $this->line("   Due Date: {$loan->due_date->format('d/m/Y')}");
            $this->line("   Overdue Days: {$overdueDays}");
            $this->line("   Current Fine: Rp " . number_format($currentFine, 0, ',', '.'));
            $this->line("   New Fine: Rp " . number_format($newFine, 0, ',', '.'));

            if ($difference > 0) {
                $this->line("   💰 Fine Increase: +Rp " . number_format($difference, 0, ',', '.'));
            } elseif ($difference < 0) {
                $this->line("   📉 Fine Decrease: Rp " . number_format($difference, 0, ',', '.'));
            } else {
                $this->line("   ✅ No change needed");
            }
            $this->newLine();
        }

        // Test 3: Check fine calculation logic
        $this->info('3. Fine Calculation Logic Test:');

        $testCases = [
            ['due_date' => Carbon::now()->subDays(1), 'expected_days' => 1],
            ['due_date' => Carbon::now()->subDays(3), 'expected_days' => 3],
            ['due_date' => Carbon::now()->subDays(7), 'expected_days' => 7],
            ['due_date' => Carbon::now()->subDays(30), 'expected_days' => 30],
        ];

        foreach ($testCases as $index => $testCase) {
            $overdueDays = Carbon::now()->diffInDays($testCase['due_date']);
            $expectedDays = $testCase['expected_days'];
            $calculatedFine = $overdueDays * $finePerDay;

            $status = $overdueDays === $expectedDays ? '✅' : '❌';
            $this->line("   {$status} Test Case " . ($index + 1) . ": {$overdueDays} days overdue, Fine: Rp " . number_format($calculatedFine, 0, ',', '.'));
        }

        $this->newLine();
        $this->info('Daily fine update test completed!');

        return 0;
    }
}
