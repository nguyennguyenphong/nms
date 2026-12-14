<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Analytics;

use App\Modules\Common\Infrastructure\Events\SiteTrafficUpdated;
use App\Models\DailyVisitStat;
use App\Modules\Admin\Application\Services\BaseService;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Cache\RedisStore;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class SiteTrafficService extends BaseService
{
    private const ONLINE_KEY = 'site_traffic:online_visitors';

    private const FALLBACK_ONLINE_KEY = 'site_traffic:online_visitors:fallback';

    private const ONLINE_TTL_SECONDS = 300;

    private const BROADCAST_LOCK_KEY = 'site_traffic:broadcast_lock';

    private const BROADCAST_THROTTLE_SECONDS = 3;

    public function recordVisit(string $visitorHash, ?CarbonInterface $visitedAt = null): void
    {
        $now = $visitedAt ? Carbon::instance($visitedAt) : now();
        $dateString = $now->toDateString();

        $this->touchOnlineVisitor($visitorHash, $now->getTimestamp());
        $isNewUnique = $this->markDailyUniqueVisitor($visitorHash, $dateString);

        $this->incrementDailyStats($dateString, $isNewUnique);
        $this->broadcastUpdateIfDue();
    }

    public function getOnlineCount(): int
    {
        $cutoff = now()->getTimestamp() - self::ONLINE_TTL_SECONDS;

        if ($this->shouldUseRedis()) {
            try {
                $redis = Redis::connection();
                $redis->zremrangebyscore(self::ONLINE_KEY, '-inf', (string) $cutoff);

                return (int) $redis->zcard(self::ONLINE_KEY);
            } catch (\Throwable) {
                // Fall back to Cache store if Redis connection is unavailable
            }
        }

        /** @var array<string, int> $entries */
        $entries = Cache::get(self::FALLBACK_ONLINE_KEY, []);
        $active = array_filter($entries, static fn (int $ts): bool => $ts >= $cutoff);

        if (count($active) !== count($entries)) {
            Cache::put(self::FALLBACK_ONLINE_KEY, $active, now()->addSeconds(self::ONLINE_TTL_SECONDS));
        }

        return count($active);
    }

    /**
     * @return array{
     *     chart: array<string, array{categories: list<string>, visitors: list<int>, pageviews: list<int>, total_visitors: int, total_pageviews: int, avg: float}>,
     *     summary: array{online_now: int, today_visitors: int, today_pageviews: int, total_visitors: int, total_pageviews: int}
     * }
     */
    public function getDashboardTrafficData(): array
    {
        $today = now()->startOfDay();
        $yearStart = $today->copy()->subMonths(11)->startOfMonth();

        $rows = DailyVisitStat::query()
            ->where('stat_date', '>=', $yearStart->toDateString())
            ->orderBy('stat_date')
            ->get()
            ->keyBy(fn (DailyVisitStat $row): string => $row->stat_date->toDateString());

        $todayRow = $rows->get($today->toDateString());
        $totals = DailyVisitStat::query()
            ->selectRaw('COALESCE(SUM(unique_visitors), 0) as total_visitors, COALESCE(SUM(pageviews), 0) as total_pageviews')
            ->first();

        return [
            'chart' => [
                '7d' => $this->buildDailyPeriod($rows, $today, 7),
                '30d' => $this->buildDailyPeriod($rows, $today, 30),
                '90d' => $this->buildDailyPeriod($rows, $today, 90),
                '1y' => $this->buildMonthlyPeriod($rows, $today, 12),
            ],
            'summary' => [
                'online_now' => $this->getOnlineCount(),
                'today_visitors' => (int) ($todayRow?->unique_visitors ?? 0),
                'today_pageviews' => (int) ($todayRow?->pageviews ?? 0),
                'total_visitors' => (int) ($totals?->total_visitors ?? 0),
                'total_pageviews' => (int) ($totals?->total_pageviews ?? 0),
            ],
        ];
    }

    private function touchOnlineVisitor(string $visitorHash, int $timestamp): void
    {
        $cutoff = $timestamp - self::ONLINE_TTL_SECONDS;

        if ($this->shouldUseRedis()) {
            try {
                $redis = Redis::connection();
                $redis->zadd(self::ONLINE_KEY, $timestamp, $visitorHash);
                $redis->zremrangebyscore(self::ONLINE_KEY, '-inf', (string) $cutoff);
                $redis->expire(self::ONLINE_KEY, self::ONLINE_TTL_SECONDS * 2);

                return;
            } catch (\Throwable) {
                // Fall back to Cache store
            }
        }

        /** @var array<string, int> $entries */
        $entries = Cache::get(self::FALLBACK_ONLINE_KEY, []);
        $entries = array_filter($entries, static fn (int $ts): bool => $ts >= $cutoff);
        $entries[$visitorHash] = $timestamp;
        Cache::put(self::FALLBACK_ONLINE_KEY, $entries, now()->addSeconds(self::ONLINE_TTL_SECONDS));
    }

    private function markDailyUniqueVisitor(string $visitorHash, string $dateString): bool
    {
        $key = "site_traffic:unique:{$dateString}";

        if ($this->shouldUseRedis()) {
            try {
                $redis = Redis::connection();
                $added = (int) $redis->sadd($key, $visitorHash);
                if ($added > 0) {
                    $redis->expire($key, 93600);
                }

                return $added > 0;
            } catch (\Throwable) {
                // Fall back to Cache store
            }
        }

        return Cache::add("{$key}:{$visitorHash}", true, now()->addHours(26));
    }

    private function incrementDailyStats(string $dateString, bool $isNewUnique): void
    {
        $this->transaction(function () use ($dateString, $isNewUnique): void {
            $updated = DailyVisitStat::query()
                ->whereDate('stat_date', $dateString)
                ->update([
                    'pageviews' => DB::raw('pageviews + 1'),
                    'unique_visitors' => DB::raw($isNewUnique ? 'unique_visitors + 1' : 'unique_visitors'),
                    'updated_at' => now(),
                ]);

            if ($updated === 0) {
                $now = now();
                $inserted = DB::table('daily_visit_stats')->insertOrIgnore([
                    'stat_date' => $dateString,
                    'pageviews' => 1,
                    'unique_visitors' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                if ($inserted === 0) {
                    DailyVisitStat::query()
                        ->whereDate('stat_date', $dateString)
                        ->update([
                            'pageviews' => DB::raw('pageviews + 1'),
                            'unique_visitors' => DB::raw($isNewUnique ? 'unique_visitors + 1' : 'unique_visitors'),
                            'updated_at' => $now,
                        ]);
                }
            }
        });
    }

    private function broadcastUpdateIfDue(): void
    {
        if (! Cache::add(self::BROADCAST_LOCK_KEY, true, self::BROADCAST_THROTTLE_SECONDS)) {
            return;
        }

        try {
            $today = DailyVisitStat::query()
                ->whereDate('stat_date', now()->toDateString())
                ->first();

            broadcast(new SiteTrafficUpdated(
                onlineNow: $this->getOnlineCount(),
                todayVisitors: (int) ($today?->unique_visitors ?? 0),
                todayPageviews: (int) ($today?->pageviews ?? 0),
            ));
        } catch (\Throwable) {
            // Do not fail request/job if broadcasting transport is offline
        }
    }

    private function shouldUseRedis(): bool
    {
        return Cache::getStore() instanceof RedisStore;
    }

    /**
     * @param  Collection<string, DailyVisitStat>  $rows
     * @return array{categories: list<string>, visitors: list<int>, pageviews: list<int>, total_visitors: int, total_pageviews: int, avg: float}
     */
    private function buildDailyPeriod($rows, Carbon $today, int $days): array
    {
        $categories = [];
        $visitors = [];
        $pageviews = [];

        for ($offset = $days - 1; $offset >= 0; $offset--) {
            $date = $today->copy()->subDays($offset);
            $key = $date->toDateString();
            $row = $rows->get($key);

            $categories[] = $date->format('d/m');
            $visitors[] = (int) ($row?->unique_visitors ?? 0);
            $pageviews[] = (int) ($row?->pageviews ?? 0);
        }

        $totalVisitors = array_sum($visitors);
        $totalPageviews = array_sum($pageviews);

        return [
            'categories' => $categories,
            'visitors' => $visitors,
            'pageviews' => $pageviews,
            'total_visitors' => $totalVisitors,
            'total_pageviews' => $totalPageviews,
            'avg' => round($totalPageviews / $days, 1),
        ];
    }

    /**
     * @param  Collection<string, DailyVisitStat>  $rows
     * @return array{categories: list<string>, visitors: list<int>, pageviews: list<int>, total_visitors: int, total_pageviews: int, avg: float}
     */
    private function buildMonthlyPeriod($rows, Carbon $today, int $months): array
    {
        $monthlyBuckets = [];
        for ($offset = $months - 1; $offset >= 0; $offset--) {
            $month = $today->copy()->subMonths($offset);
            $monthlyBuckets[$month->format('Y-m')] = [
                'label' => $month->format('m/Y'),
                'visitors' => 0,
                'pageviews' => 0,
            ];
        }

        foreach ($rows as $row) {
            $monthKey = $row->stat_date->format('Y-m');
            if (isset($monthlyBuckets[$monthKey])) {
                $monthlyBuckets[$monthKey]['visitors'] += (int) $row->unique_visitors;
                $monthlyBuckets[$monthKey]['pageviews'] += (int) $row->pageviews;
            }
        }

        $categories = [];
        $visitors = [];
        $pageviews = [];

        foreach ($monthlyBuckets as $bucket) {
            $categories[] = $bucket['label'];
            $visitors[] = $bucket['visitors'];
            $pageviews[] = $bucket['pageviews'];
        }

        $totalVisitors = array_sum($visitors);
        $totalPageviews = array_sum($pageviews);

        return [
            'categories' => $categories,
            'visitors' => $visitors,
            'pageviews' => $pageviews,
            'total_visitors' => $totalVisitors,
            'total_pageviews' => $totalPageviews,
            'avg' => round($totalPageviews / $months, 1),
        ];
    }
}
