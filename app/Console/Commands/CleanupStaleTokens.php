<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\UserDevice;
use Illuminate\Support\Facades\Log;

class CleanupStaleTokens extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fcm:cleanup-tokens {--days=90 : Number of days since last seen to consider token stale}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up stale and orphaned FCM device tokens older than the specified days threshold';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $days = (int) $this->option('days');
        $this->info("Scanning for FCM device tokens inactive for more than {$days} days...");

        // 1. Delete stale device tokens
        $staleQuery = UserDevice::stale($days);
        $staleCount = $staleQuery->count();

        if ($staleCount > 0) {
            $staleQuery->delete();
            $this->info("Successfully deleted {$staleCount} stale device token(s).");
            Log::info("fcm:cleanup-tokens deleted {$staleCount} stale device tokens older than {$days} days.");
        } else {
            $this->info("No stale device tokens found older than {$days} days.");
        }

        // 2. Clean up any orphaned device records
        $orphanedQuery = UserDevice::whereDoesntHave('user');
        $orphanedCount = $orphanedQuery->count();

        if ($orphanedCount > 0) {
            $orphanedQuery->delete();
            $this->info("Successfully deleted {$orphanedCount} orphaned device token(s).");
            Log::info("fcm:cleanup-tokens deleted {$orphanedCount} orphaned device tokens.");
        }

        $totalCleaned = $staleCount + $orphanedCount;
        $this->info("Token cleanup complete. Total removed: {$totalCleaned}");

        return Command::SUCCESS;
    }
}
