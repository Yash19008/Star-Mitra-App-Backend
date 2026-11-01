<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Services\FirebaseService;

class SyncFcmTopicTokens extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fcm:sync-topic {topic=all_users : The topic name to subscribe users to}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Batch subscribe existing database device tokens to an FCM topic in groups of 1,000';

    /**
     * Execute the console command.
     */
    public function handle(FirebaseService $firebaseService): int
    {
        $topic = $this->argument('topic');
        $this->info("Starting FCM topic subscription to topic: '{$topic}'...");

        $hasDevices = \App\Models\UserDevice::count() > 0;
        $tokenColumn = $hasDevices ? 'fcm_token' : 'firebase_id';
        $query = $hasDevices
            ? \App\Models\UserDevice::whereNotNull('fcm_token')->where('fcm_token', '!=', '')
            : User::whereNotNull('firebase_id')->where('firebase_id', '!=', '');

        $totalTokens = $query->count();

        if ($totalTokens === 0) {
            $this->warn('No device tokens found in database.');
            return Command::SUCCESS;
        }

        $this->info("Found {$totalTokens} device tokens. Processing in batches of 1,000...");
        $bar = $this->output->createProgressBar($totalTokens);
        $bar->start();

        $totalSubscribed = 0;
        $totalFailed = 0;

        $query->chunk(1000, function ($records) use ($firebaseService, $topic, $tokenColumn, &$totalSubscribed, &$totalFailed, $bar) {
            $tokens = $records->pluck($tokenColumn)->filter()->unique()->values()->all();

            if (!empty($tokens)) {
                $result = $firebaseService->subscribeTokensToTopic($tokens, $topic);

                if (!empty($result['success'])) {
                    $totalSubscribed += ($result['subscribed_count'] ?? count($tokens));
                    $totalFailed += (count($tokens) - ($result['subscribed_count'] ?? count($tokens)));
                } else {
                    $totalFailed += count($tokens);
                    $this->error("\nBatch error: " . ($result['error'] ?? 'Unknown error'));
                }
            }

            $bar->advance(count($users));
        });

        $bar->finish();
        $this->newLine(2);

        $this->info("Finished! Successfully subscribed: {$totalSubscribed} tokens. Failed/Invalid: {$totalFailed} tokens.");
        return Command::SUCCESS;
    }
}
