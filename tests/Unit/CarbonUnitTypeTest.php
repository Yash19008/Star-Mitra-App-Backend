<?php

namespace Tests\Unit;

use App\Http\Controllers\Controller;
use App\Jobs\SendPushNotificationJob;
use App\Models\PushNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use ReflectionMethod;
use Tests\TestCase;

class CarbonUnitTypeTest extends TestCase
{
    public function test_build_new_flag_payload_handles_string_days_and_edge_cases(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 11, 12, 0, 0));

        try {
            $controller = new class extends Controller {
                public function exposeBuildNewFlagPayload(Request $request): array
                {
                    return $this->buildNewFlagPayload($request);
                }
            };

            $withStringDays = $controller->exposeBuildNewFlagPayload(new Request([
                'is_new' => 'true',
                'is_new_expiry' => '7',
            ]));

            $this->assertSame('true', $withStringDays['is_new']);
            $this->assertSame('2026-12-18 12:00:00', $withStringDays['is_new_expiry']);
            $this->assertSame(7, $withStringDays['is_new_days']);

            $withZeroDays = $controller->exposeBuildNewFlagPayload(new Request([
                'is_new' => 'false',
                'is_new_expiry' => '0',
            ]));

            $this->assertSame('false', $withZeroDays['is_new']);
            $this->assertNull($withZeroDays['is_new_expiry']);
            $this->assertSame(0, $withZeroDays['is_new_days']);

            $withEmptyDays = $controller->exposeBuildNewFlagPayload(new Request([
                'is_new' => null,
                'is_new_expiry' => '',
            ]));

            $this->assertSame('false', $withEmptyDays['is_new']);
            $this->assertNull($withEmptyDays['is_new_expiry']);
            $this->assertNull($withEmptyDays['is_new_days']);

            $withNonNumeric = $controller->exposeBuildNewFlagPayload(new Request([
                'is_new' => 'true',
                'is_new_expiry' => 'invalid',
            ]));

            $this->assertNull($withNonNumeric['is_new_expiry']);
            $this->assertNull($withNonNumeric['is_new_days']);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_send_push_notification_job_calculate_next_run_at_handles_string_recurring_day(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 2, 15, 10, 0, 0));

        try {
            $notification = new PushNotification();
            $notification->is_recurring = true;
            $notification->frequency = 'monthly';
            $notification->recurring_day = '31';
            $notification->next_run_at = Carbon::create(2026, 1, 31, 9, 0, 0);

            $job = new SendPushNotificationJob($notification);
            $method = new ReflectionMethod($job, 'calculateNextRunAt');
            $method->setAccessible(true);

            /** @var Carbon $nextRun */
            $nextRun = $method->invoke($job);

            $this->assertInstanceOf(Carbon::class, $nextRun);
            $this->assertSame('2026-02-28 09:00:00', $nextRun->toDateTimeString());
        } finally {
            Carbon::setTestNow();
        }
    }
}
