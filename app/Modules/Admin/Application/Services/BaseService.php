<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Base class for application services.
 *
 * Centralizes database transaction boundaries, stats caching,
 * and cache invalidation across module services.
 */
abstract class BaseService
{
    protected const STATS_CACHE_TTL_MINUTES = 10;

    /**
     * Execute a callback inside a database transaction.
     *
     * @template TReturn
     *
     * @param  callable(): TReturn  $callback
     * @return TReturn
     */
    protected function transaction(callable $callback): mixed
    {
        return DB::transaction($callback);
    }

    /**
     * Remember aggregate stats in cache using the standard TTL.
     *
     * @param  callable(): array<string, mixed>  $resolver
     * @return array<string, mixed>
     */
    protected function rememberStats(string $cacheKey, callable $resolver): array
    {
        /** @var array<string, mixed> $stats */
        $stats = Cache::remember(
            $cacheKey,
            now()->addMinutes(static::STATS_CACHE_TTL_MINUTES),
            $resolver
        );

        return $stats;
    }

    /**
     * Forget one or more cache keys.
     */
    protected function forgetCacheKeys(string ...$keys): void
    {
        foreach ($keys as $key) {
            if ($key !== '') {
                Cache::forget($key);
            }
        }
    }
}
