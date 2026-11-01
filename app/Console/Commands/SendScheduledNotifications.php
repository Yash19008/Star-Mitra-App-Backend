<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PushNotification;
use App\Jobs\SendPushNotificationJob;

class SendScheduledNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifications:send-scheduled';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send scheduled and recurring push notifications';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Auto-recover any jobs stuck in 'sending' state for > 30 minutes (e.g. worker crashed)
        PushNotification::where('status', 'sending')
            ->where('updated_at', '<', now()->subMinutes(30))
            ->update([
                'status' => 'failed',
                'error_log' => 'Notification timed out while in sending state'
            ]);

        $notifications = PushNotification::due()->get();

        foreach ($notifications as $notification) {
            try {
                $notification->update(['status' => 'sending']);
                SendPushNotificationJob::dispatch($notification);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error("Failed to dispatch push notification #{$notification->id}: " . $e->getMessage());
                $notification->update([
                    'status' => 'failed',
                    'error_log' => 'Queue dispatch error: ' . $e->getMessage(),
                ]);
            }
        }

        $this->info("Dispatched {$notifications->count()} notifications.");
    }
}
