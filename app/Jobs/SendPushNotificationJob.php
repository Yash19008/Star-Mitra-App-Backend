<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\PushNotification;
use App\Services\FirebaseService;
use Exception;
use Illuminate\Support\Facades\Log;

class SendPushNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $notification;

    /**
     * The number of times the job may be attempted.
     */
    public $tries = 3;

    /**
     * Calculate the number of seconds to wait before retrying the job.
     */
    public $backoff = [60, 300, 900];

    /**
     * Create a new job instance.
     */
    public function __construct(PushNotification $notification)
    {
        $this->notification = $notification;
    }

    /**
     * Execute the job.
     */
    public function handle(FirebaseService $firebaseService): void
    {
        if ($this->notification->status === 'cancelled') {
            return;
        }

        $this->notification->update(['status' => 'sending']);

        try {
            $targetType = $this->notification->target_type ?? 'topic';
            $topic = $this->notification->topic_name ?? 'all_users';

            if ($targetType === 'topic') {
                $deviceCount = \App\Models\UserDevice::count();
                $totalUsers = $deviceCount > 0 ? $deviceCount : \App\Models\User::whereNotNull('firebase_id')->where('firebase_id', '!=', '')->count();
                $result = $firebaseService->sendToTopic(
                    $topic,
                    $this->notification->title,
                    $this->notification->body,
                    $this->notification->image_url,
                    $this->notification->link
                );

                if ($result['success']) {
                    $this->notification->sent_count = $totalUsers;
                    $this->notification->success_count = $totalUsers;
                    $this->notification->error_log = "Sent via FCM Topic: {$topic} (Message ID: " . ($result['message_id'] ?? 'N/A') . ")";
                } else {
                    $errorMsg = "Topic Send Failed: " . ($result['error'] ?? 'Unknown error');
                    $this->notification->error_log = $errorMsg;
                    throw new Exception($errorMsg);
                }
            } else {
                $result = $firebaseService->sendToAllUsers($this->notification);

                $this->notification->sent_count = $result['sent'] + $result['failed'];
                $this->notification->success_count = $result['sent'];
                
                if ($result['failed'] > 0) {
                    $this->notification->error_log = implode("\n", $result['errors']);
                }
            }

            $this->notification->last_sent_at = now();

            // Handle recurring schedule
            if ($this->notification->is_recurring) {
                $this->notification->status = 'pending';
                $this->notification->next_run_at = $this->calculateNextRunAt();
            } else {
                $this->notification->status = 'sent';
            }

            $this->notification->save();
        } catch (Exception $e) {
            Log::error('SendPushNotificationJob Error: ' . $e->getMessage());
            
            $this->notification->update([
                'status' => 'failed',
                'error_log' => $e->getMessage(),
            ]);
            
            throw $e;
        }
    }

    private function calculateNextRunAt()
    {
        $baseTime = $this->notification->next_run_at ?? $this->notification->scheduled_at ?? now();
        $nextRun = \Carbon\Carbon::parse($baseTime)->copy();

        if ($this->notification->is_recurring) {
            while ($nextRun <= now()) {
                if ($this->notification->frequency === 'daily') {
                    $nextRun->addDay();
                } elseif ($this->notification->frequency === 'weekly') {
                    $nextRun->addWeek();
                } elseif ($this->notification->frequency === 'monthly') {
                    $nextRun->addMonthNoOverflow();
                    // Ensure the day of month is capped to the actual days in the new month
                    if ($this->notification->recurring_day) {
                        $nextRun->day(min((int) $this->notification->recurring_day, $nextRun->daysInMonth));
                    }
                }
            }
            return $nextRun;
        }

        return null;
    }
}
