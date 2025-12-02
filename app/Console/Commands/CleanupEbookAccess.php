<?php

namespace App\Console\Commands;

use App\Models\EbookAccess;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CleanupEbookAccess extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ebooks:cleanup 
                            {--days=30 : Number of days to keep expired/rejected data}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cleanup expired and rejected ebook access data older than specified days';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $days = $this->option('days');
        $cutoffDate = Carbon::now()->subDays($days);
        
        $this->info("🧹 Cleaning up ebook access data older than {$days} days...");
        $this->line("Cutoff date: {$cutoffDate->format('Y-m-d H:i:s')}");
        $this->line('');

        // 1. Cleanup EXPIRED accesses (> 30 days from expiry_date)
        $expiredCount = $this->cleanupExpired($cutoffDate);
        
        // 2. Cleanup REJECTED accesses (> 30 days from rejected_at)
        $rejectedCount = $this->cleanupRejected($cutoffDate);
        
        // Summary
        $totalDeleted = $expiredCount + $rejectedCount;
        
        $this->line('');
        $this->info("✅ Cleanup completed!");
        $this->table(
            ['Category', 'Deleted'],
            [
                ['Expired (old)', $expiredCount],
                ['Rejected (old)', $rejectedCount],
                ['Total', $totalDeleted],
            ]
        );

        return 0;
    }

    /**
     * Cleanup expired accesses older than cutoff date
     */
    protected function cleanupExpired($cutoffDate)
    {
        $this->line('🔍 Finding expired accesses to cleanup...');
        
        // Find expired accesses where expiry_date is older than cutoff
        $expiredAccesses = EbookAccess::where('status', 'expired')
            ->where('expiry_date', '<=', $cutoffDate)
            ->get();

        $count = $expiredAccesses->count();

        if ($count === 0) {
            $this->line('   ℹ️  No old expired accesses found.');
            return 0;
        }

        // Delete with logging
        foreach ($expiredAccesses as $access) {
            $this->line("   🗑️  Deleting: {$access->ebook->title} - {$access->getBorrowerName()} (Expired: {$access->expiry_date})");
            $access->delete();
        }

        $this->line("   ✅ Deleted {$count} expired access(es)");
        
        return $count;
    }

    /**
     * Cleanup rejected accesses older than cutoff date
     */
    protected function cleanupRejected($cutoffDate)
    {
        $this->line('');
        $this->line('🔍 Finding rejected accesses to cleanup...');
        
        // Find rejected accesses where rejected_at is older than cutoff
        $rejectedAccesses = EbookAccess::where('status', 'rejected')
            ->where('rejected_at', '<=', $cutoffDate)
            ->get();

        $count = $rejectedAccesses->count();

        if ($count === 0) {
            $this->line('   ℹ️  No old rejected accesses found.');
            return 0;
        }

        // Delete with logging
        foreach ($rejectedAccesses as $access) {
            $rejectedDate = $access->rejected_at ? $access->rejected_at->format('Y-m-d') : 'Unknown';
            $this->line("   🗑️  Deleting: {$access->ebook->title} - {$access->getBorrowerName()} (Rejected: {$rejectedDate})");
            $access->delete();
        }

        $this->line("   ✅ Deleted {$count} rejected access(es)");
        
        return $count;
    }
}
