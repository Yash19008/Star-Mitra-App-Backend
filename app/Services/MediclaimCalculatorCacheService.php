<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class MediclaimCalculatorCacheService
{
    public const CACHE_VERSION_KEY = 'mediclaim_calc:version';
    public const CACHE_TTL_SECONDS = 3600;

    /**
     * Get the current cache version integer.
     */
    public function version(): int
    {
        $version = Cache::get(self::CACHE_VERSION_KEY);

        if ($version === null || !is_numeric($version) || (int) $version < 1) {
            Cache::forever(self::CACHE_VERSION_KEY, 1);
            return 1;
        }

        return (int) $version;
    }

    /**
     * Atomically bump the cache version to invalidate all cached entries in O(1).
     * Compatible with file, database, and redis cache drivers (no cache tags required).
     */
    public function flush(): int
    {
        Cache::add(self::CACHE_VERSION_KEY, 1);

        $incremented = Cache::increment(self::CACHE_VERSION_KEY);

        if ($incremented === false || (int) $incremented < 1) {
            $next = $this->version() + 1;
            Cache::forever(self::CACHE_VERSION_KEY, $next);
            return $next;
        }

        return (int) $incremented;
    }

    /**
     * Build a version-scoped cache key.
     */
    public function key(string $suffix): string
    {
        return 'mediclaim_calc:v' . $this->version() . ':' . $suffix;
    }

    /**
     * Retrieve an item from cache or compute and store it for the default TTL.
     *
     * @template TValue
     * @param  string  $suffix
     * @param  callable(): TValue  $callback
     * @return TValue
     */
    public function remember(string $suffix, callable $callback): mixed
    {
        return Cache::remember($this->key($suffix), self::CACHE_TTL_SECONDS, $callback);
    }
}
