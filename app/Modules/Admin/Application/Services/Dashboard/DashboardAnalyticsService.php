<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Dashboard;

use App\Models\ActivityLog;
use App\Models\Buddhist;
use App\Models\Comment;
use App\Models\EmailSubscriber;
use App\Models\MemorialTablet;
use App\Models\Monastic;
use App\Models\PrayerRequest;
use App\Models\TempleEvent;
use App\Models\TempleMedia;
use App\Models\TempleNews;
use App\Models\TempleNewsCategory;
use App\Models\TempleRetreat;
use App\Models\User;
use App\Models\VolunteerTeam;
use Carbon\Carbon;
use Illuminate\Support\Str;

/**
 * Aggregates and formats dashboard KPIs, time-series charts, top news, and recent activity feeds.
 */
class DashboardAnalyticsService
{
    /**
     * @return array{
     *     totalNews: int,
     *     publishedNewsCount: int,
     *     draftNewsCount: int,
     *     totalNewsViews: int,
     *     averageViews: int,
     *     totalShares: int,
     *     totalCategories: int,
     *     totalComments: int,
     *     pendingCommentsCount: int,
     *     totalMedia: int,
     *     totalSubscribers: int,
     *     totalBuddhists: int,
     *     totalMonastics: int,
     *     totalVolunteerTeams: int,
     *     totalPrayerRequests: int,
     *     totalMemorialTablets: int,
     *     totalEvents: int,
     *     totalRetreats: int
     * }
     */
    public function getSummaryMetrics(): array
    {
        $newsStats = TempleNews::query()
            ->selectRaw("COUNT(*) as total, SUM(CASE WHEN LOWER(status) = 'published' THEN 1 ELSE 0 END) as published, SUM(CASE WHEN LOWER(status) = 'draft' THEN 1 ELSE 0 END) as draft, COALESCE(SUM(view_count), 0) as views, COALESCE(SUM(share_count), 0) as shares")
            ->first();

        $commentStats = Comment::query()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_approved = false THEN 1 ELSE 0 END) as pending')
            ->first();

        $totalNews = (int) ($newsStats?->total ?? 0);
        $totalViews = (int) ($newsStats?->views ?? 0);

        return [
            'totalNews' => $totalNews,
            'publishedNewsCount' => (int) ($newsStats?->published ?? 0),
            'draftNewsCount' => (int) ($newsStats?->draft ?? 0),
            'totalNewsViews' => $totalViews,
            'averageViews' => $totalNews > 0 ? (int) round($totalViews / $totalNews) : 0,
            'totalShares' => (int) ($newsStats?->shares ?? 0),
            'totalCategories' => TempleNewsCategory::query()->count(),
            'totalComments' => (int) ($commentStats?->total ?? 0),
            'pendingCommentsCount' => (int) ($commentStats?->pending ?? 0),
            'totalMedia' => TempleMedia::query()->count(),
            'totalSubscribers' => EmailSubscriber::query()->whereIn('status', ['active', 'verified'])->count(),
            'totalBuddhists' => Buddhist::query()->count(),
            'totalMonastics' => Monastic::query()->count(),
            'totalVolunteerTeams' => VolunteerTeam::query()->count(),
            'totalPrayerRequests' => PrayerRequest::query()->count(),
            'totalMemorialTablets' => MemorialTablet::query()->count(),
            'totalEvents' => TempleEvent::query()->count(),
            'totalRetreats' => TempleRetreat::query()->count(),
        ];
    }

    /**
     * @return list<array{
     *     id: int,
     *     title: string,
     *     category: string,
     *     author: string,
     *     status: string,
     *     views: int,
     *     createdAt: string|null,
     *     publishedAt: string|null,
     *     detailUrl: string
     * }>
     */
    public function getTopViewedNews(int $limit = 10): array
    {
        return TempleNews::query()
            ->with(['category:id,name', 'creator:id,username', 'author:id,username'])
            ->select([
                'id',
                'category_id',
                'author_id',
                'created_by',
                'title',
                'status',
                'view_count',
                'created_at',
                'published_at',
            ])
            ->orderByDesc('view_count')
            ->limit($limit)
            ->get()
            ->map(static function (object $news): array {
                $authorName = $news->creator?->username
                    ?? $news->author?->username
                    ?? 'Ban biên tập';

                return [
                    'id' => $news->id,
                    'title' => $news->title,
                    'category' => $news->category?->name ?: 'Chưa phân loại',
                    'author' => $authorName !== '' ? $authorName : 'Ban biên tập',
                    'status' => (string) $news->status,
                    'views' => (int) $news->view_count,
                    'createdAt' => $news->created_at?->toIso8601String(),
                    'publishedAt' => $news->published_at?->toIso8601String(),
                    'detailUrl' => route('admin.temple-news.detail', $news->id),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return list<array{
     *     type: string,
     *     title: string,
     *     userName: string,
     *     timeAgo: string,
     *     href: string|null
     * }>
     */
    public function getRecentActivities(int $limit = 15): array
    {
        $activities = [
            ...$this->collectSystemLogActivities($limit),
            ...$this->collectNewsActivities(),
            ...$this->collectCommentActivities(),
            ...$this->collectEventActivities(),
        ];

        usort($activities, static function (array $a, array $b): int {
            $tA = $a['time'] instanceof Carbon ? $a['time']->timestamp : 0;
            $tB = $b['time'] instanceof Carbon ? $b['time']->timestamp : 0;

            return $tB <=> $tA;
        });

        return array_map(
            fn (array $activity): array => $this->formatActivityItem($activity),
            array_slice($activities, 0, $limit)
        );
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function collectSystemLogActivities(int $limit): array
    {
        try {
            $logs = ActivityLog::query()
                ->select(['id', 'description', 'created_at'])
                ->latest('created_at')
                ->limit($limit)
                ->get();

            return $logs->map(static fn (object $log): array => [
                'badge_label' => 'Hệ thống',
                'title' => $log->description ?: 'Thực hiện tác vụ trong hệ thống',
                'link' => route('admin.activity-log.index'),
                'user_name' => 'Quản trị viên',
                'time' => $log->created_at ?: now(),
            ])->all();
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function collectNewsActivities(): array
    {
        $recentNews = TempleNews::query()
            ->with(['creator:id,username'])
            ->select(['id', 'title', 'created_by', 'created_at'])
            ->latest('created_at')
            ->limit(10)
            ->get();

        return $recentNews->map(static fn (object $newsItem): array => [
            'badge_label' => 'Tin tức',
            'title' => 'Đăng tải bài viết: '.$newsItem->title,
            'link' => route('admin.temple-news.detail', $newsItem->id),
            'user_name' => $newsItem->creator?->username ?: 'Ban Biên Tập',
            'time' => $newsItem->created_at ?: now(),
        ])->all();
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function collectCommentActivities(): array
    {
        $recentComments = Comment::query()
            ->with(['creator:id,username', 'user:id,username'])
            ->select(['id', 'user_id', 'created_by', 'content', 'created_at'])
            ->latest('created_at')
            ->limit(8)
            ->get();

        return $recentComments->map(static function (object $comment): array {
            $userName = $comment->creator?->username
                ?? $comment->user?->username
                ?? 'Phật tử độc giả';

            return [
                'badge_label' => 'Bình luận',
                'title' => 'Độc giả gửi bình luận: "'.Str::limit((string) $comment->content, 45).'"',
                'link' => route('admin.comments.index'),
                'user_name' => $userName !== '' ? $userName : 'Phật tử độc giả',
                'time' => $comment->created_at ?: now(),
            ];
        })->all();
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function collectEventActivities(): array
    {
        $recentEvents = TempleEvent::query()
            ->select(['id', 'title', 'created_at'])
            ->whereNotNull('created_at')
            ->latest('created_at')
            ->limit(6)
            ->get();

        return $recentEvents->map(static fn (object $event): array => [
            'badge_label' => 'Sự kiện',
            'title' => 'Lên lịch sự kiện Phật sự: '.$event->title,
            'link' => route('admin.temple-event.detail', $event->id),
            'user_name' => 'Ban Trị Sự',
            'time' => $event->created_at,
        ])->all();
    }

    /**
     * @param  array<string, mixed>  $activity
     * @return array<string, mixed>
     */
    private function formatActivityItem(array $activity): array
    {
        $time = $activity['time'] ?? null;

        return [
            'type' => $activity['badge_label'],
            'title' => $activity['title'],
            'userName' => $activity['user_name'],
            'timeAgo' => $time instanceof Carbon ? $time->diffForHumans() : 'Vừa xong',
            'href' => $activity['link'] ?? null,
        ];
    }

    /**
     * @return array{
     *     chart: array<string, array<string, mixed>>,
     *     summary: array{total_users: int, active_rate: float}
     * }
     */
    public function getUserRegistrationData(): array
    {
        $now = now();
        $yearStart = $now->copy()->subMonths(11)->startOfMonth();

        $userTotals = User::query()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_active = true THEN 1 ELSE 0 END) as active')
            ->first();

        $totalUsers = (int) ($userTotals?->total ?? 0);
        $activeCount = (int) ($userTotals?->active ?? 0);

        $usersByDay = [];
        $users = User::query()
            ->select(['created_at'])
            ->where('created_at', '>=', $yearStart)
            ->get();

        foreach ($users as $user) {
            if ($user->created_at) {
                $dayKey = $user->created_at->format('d-m-Y');
                $usersByDay[$dayKey] = ($usersByDay[$dayKey] ?? 0) + 1;
            }
        }

        $buddhistsByDay = [];
        $buddhists = Buddhist::query()
            ->select(['created_at'])
            ->where('created_at', '>=', $yearStart)
            ->get();

        foreach ($buddhists as $buddhist) {
            if ($buddhist->created_at) {
                $dayKey = $buddhist->created_at->format('d-m-Y');
                $buddhistsByDay[$dayKey] = ($buddhistsByDay[$dayKey] ?? 0) + 1;
            }
        }

        return [
            'chart' => $this->buildTimeSeriesPeriods(
                $now,
                $usersByDay,
                $buddhistsByDay,
                [
                    'primary_key' => 'users',
                    'secondary_key' => 'buddhists',
                    'primary_total_key' => 'total_users',
                    'secondary_total_key' => 'total_buddhists',
                ],
            ),
            'summary' => [
                'total_users' => $totalUsers,
                'active_rate' => $totalUsers > 0 ? round(($activeCount / $totalUsers) * 100, 1) : 100.0,
            ],
        ];
    }

    /**
     * @return array{
     *     chart: array<string, array<string, mixed>>,
     *     summary: array{total: int, active: int, pending: int, unsubscribed: int, active_rate: float}
     * }
     */
    public function getEmailSubscriberData(): array
    {
        $now = now();
        $yearStart = $now->copy()->subMonths(11)->startOfMonth();

        $counts = EmailSubscriber::query()
            ->selectRaw("COUNT(*) as total, SUM(CASE WHEN status IN ('active', 'verified') THEN 1 ELSE 0 END) as active, SUM(CASE WHEN status = 'unsubscribed' THEN 1 ELSE 0 END) as unsubscribed")
            ->first();

        $total = (int) ($counts?->total ?? 0);
        $active = (int) ($counts?->active ?? 0);
        $unsubscribed = (int) ($counts?->unsubscribed ?? 0);
        $pending = max(0, $total - $active - $unsubscribed);

        $subscribedByDay = [];
        $unsubscribedByDay = [];

        $subscribers = EmailSubscriber::query()
            ->select(['subscribed_at', 'unsubscribed_at', 'status', 'created_at', 'updated_at'])
            ->where(static function ($query) use ($yearStart): void {
                $query->where('subscribed_at', '>=', $yearStart)
                    ->orWhere('created_at', '>=', $yearStart)
                    ->orWhere('unsubscribed_at', '>=', $yearStart);
            })
            ->get();

        foreach ($subscribers as $subscriber) {
            $subscribedDate = $subscriber->subscribed_at ?? $subscriber->created_at;
            if ($subscribedDate) {
                $dayKey = $subscribedDate->format('d-m-Y');
                $subscribedByDay[$dayKey] = ($subscribedByDay[$dayKey] ?? 0) + 1;
            }

            $unsubscribedDate = $subscriber->unsubscribed_at;
            if (! $unsubscribedDate && strtolower((string) $subscriber->status) === 'unsubscribed') {
                $unsubscribedDate = $subscriber->updated_at;
            }
            if ($unsubscribedDate) {
                $dayKey = $unsubscribedDate->format('d-m-Y');
                $unsubscribedByDay[$dayKey] = ($unsubscribedByDay[$dayKey] ?? 0) + 1;
            }
        }

        return [
            'chart' => $this->buildTimeSeriesPeriods(
                $now,
                $subscribedByDay,
                $unsubscribedByDay,
                [
                    'primary_key' => 'subscribed',
                    'secondary_key' => 'unsubscribed',
                    'primary_total_key' => 'total_subscribed',
                    'secondary_total_key' => 'total_unsubscribed',
                ],
            ),
            'summary' => [
                'total' => $total,
                'active' => $active,
                'pending' => $pending,
                'unsubscribed' => $unsubscribed,
                'active_rate' => $total > 0 ? round(($active / $total) * 100, 1) : 0.0,
            ],
        ];
    }

    /**
     * Build 7d, 30d, 90d, and 1y chart series from daily count maps.
     *
     * @param  array<string, int>  $primaryByDay
     * @param  array<string, int>  $secondaryByDay
     * @param  array{
     *     primary_key: string,
     *     secondary_key: string,
     *     primary_total_key: string,
     *     secondary_total_key: string
     * }  $keys
     * @return array<string, array<string, mixed>>
     */
    private function buildTimeSeriesPeriods(
        Carbon $now,
        array $primaryByDay,
        array $secondaryByDay,
        array $keys = [
            'primary_key' => 'primary',
            'secondary_key' => 'secondary',
            'primary_total_key' => 'primary_total',
            'secondary_total_key' => 'secondary_total',
        ],
    ): array {
        return [
            '7d' => $this->aggregateDailyBuckets($now, $primaryByDay, $secondaryByDay, 7, 1, $keys),
            '30d' => $this->aggregateDailyBuckets($now, $primaryByDay, $secondaryByDay, 6, 5, $keys),
            '90d' => $this->aggregateDailyBuckets($now, $primaryByDay, $secondaryByDay, 6, 15, $keys),
            '1y' => $this->aggregateMonthlyBuckets($now, $primaryByDay, $secondaryByDay, 12, $keys),
        ];
    }

    /**
     * @param  array<string, int>  $primaryByDay
     * @param  array<string, int>  $secondaryByDay
     * @param  array{
     *     primary_key: string,
     *     secondary_key: string,
     *     primary_total_key: string,
     *     secondary_total_key: string
     * }  $keys
     * @return array<string, mixed>
     */
    private function aggregateDailyBuckets(
        Carbon $now,
        array $primaryByDay,
        array $secondaryByDay,
        int $bucketCount,
        int $daysPerBucket,
        array $keys = [
            'primary_key' => 'primary',
            'secondary_key' => 'secondary',
            'primary_total_key' => 'primary_total',
            'secondary_total_key' => 'secondary_total',
        ],
    ): array {
        $labels = [];
        $primarySeries = [];
        $secondarySeries = [];
        $primaryTotal = 0;
        $secondaryTotal = 0;

        for ($i = $bucketCount - 1; $i >= 0; $i--) {
            $startDate = $now->copy()->subDays(($i + 1) * $daysPerBucket - 1);
            $endDate = $now->copy()->subDays($i * $daysPerBucket);
            $labels[] = $daysPerBucket === 1
                ? $endDate->format('d/m')
                : $startDate->format('d/m').' - '.$endDate->format('d/m');

            $pCount = 0;
            $sCount = 0;
            for ($d = $startDate->copy(); $d->lte($endDate); $d->addDay()) {
                $key = $d->format('d-m-Y');
                $pCount += ($primaryByDay[$key] ?? 0);
                $sCount += ($secondaryByDay[$key] ?? 0);
            }

            $primarySeries[] = $pCount;
            $secondarySeries[] = $sCount;
            $primaryTotal += $pCount;
            $secondaryTotal += $sCount;
        }

        $totalDays = $bucketCount * $daysPerBucket;

        return [
            'categories' => $labels,
            $keys['primary_key'] => $primarySeries,
            $keys['secondary_key'] => $secondarySeries,
            $keys['primary_total_key'] => $primaryTotal,
            $keys['secondary_total_key'] => $secondaryTotal,
            'avg' => round($primaryTotal / $totalDays, 1),
        ];
    }

    /**
     * @param  array<string, int>  $primaryByDay
     * @param  array<string, int>  $secondaryByDay
     * @param  array{
     *     primary_key: string,
     *     secondary_key: string,
     *     primary_total_key: string,
     *     secondary_total_key: string
     * }  $keys
     * @return array<string, mixed>
     */
    private function aggregateMonthlyBuckets(
        Carbon $now,
        array $primaryByDay,
        array $secondaryByDay,
        int $monthCount,
        array $keys = [
            'primary_key' => 'primary',
            'secondary_key' => 'secondary',
            'primary_total_key' => 'primary_total',
            'secondary_total_key' => 'secondary_total',
        ],
    ): array {
        $labels = [];
        $primarySeries = [];
        $secondarySeries = [];
        $primaryTotal = 0;
        $secondaryTotal = 0;

        for ($i = $monthCount - 1; $i >= 0; $i--) {
            $monthDate = $now->copy()->subMonths($i);
            $labels[] = 'T'.$monthDate->format('m/y');

            $pCount = 0;
            $sCount = 0;
            $startOfMonth = $monthDate->copy()->startOfMonth();
            $endOfMonth = $monthDate->copy()->endOfMonth();

            for ($d = $startOfMonth->copy(); $d->lte($endOfMonth); $d->addDay()) {
                $key = $d->format('d-m-Y');
                $pCount += ($primaryByDay[$key] ?? 0);
                $sCount += ($secondaryByDay[$key] ?? 0);
            }

            $primarySeries[] = $pCount;
            $secondarySeries[] = $sCount;
            $primaryTotal += $pCount;
            $secondaryTotal += $sCount;
        }

        return [
            'categories' => $labels,
            $keys['primary_key'] => $primarySeries,
            $keys['secondary_key'] => $secondarySeries,
            $keys['primary_total_key'] => $primaryTotal,
            $keys['secondary_total_key'] => $secondaryTotal,
            'avg' => round($primaryTotal / $monthCount, 1),
        ];
    }
}
