<?php

namespace Tests\Unit;

use App\Services\MediclaimCalculatorCacheService;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class MediclaimCalculatorCacheServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_version_initializes_to_one_and_increments_on_flush(): void
    {
        $service = new MediclaimCalculatorCacheService();

        $this->assertSame(1, $service->version());
        $this->assertSame('mediclaim_calc:v1:sample', $service->key('sample'));

        $nextVersion = $service->flush();
        $this->assertSame(2, $nextVersion);
        $this->assertSame(2, $service->version());
        $this->assertSame('mediclaim_calc:v2:sample', $service->key('sample'));
    }

    public function test_remember_caches_value_and_flush_invalidates_it(): void
    {
        $service = new MediclaimCalculatorCacheService();
        $calls = 0;

        $first = $service->remember('categories:active=1', function () use (&$calls) {
            $calls++;
            return ['count' => $calls];
        });

        $second = $service->remember('categories:active=1', function () use (&$calls) {
            $calls++;
            return ['count' => $calls];
        });

        $this->assertSame(['count' => 1], $first);
        $this->assertSame(['count' => 1], $second);
        $this->assertSame(1, $calls);

        $service->flush();

        $third = $service->remember('categories:active=1', function () use (&$calls) {
            $calls++;
            return ['count' => $calls];
        });

        $this->assertSame(['count' => 2], $third);
        $this->assertSame(2, $calls);
    }

    public function test_flush_on_cold_cache_bumps_past_default_version(): void
    {
        $service = new MediclaimCalculatorCacheService();

        $version = $service->flush();

        $this->assertSame(2, $version);
        $this->assertSame(2, $service->version());
    }
}
