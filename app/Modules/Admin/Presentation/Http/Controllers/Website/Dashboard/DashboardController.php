<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Dashboard;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;
use App\Modules\Admin\Application\Services\Analytics\SiteTrafficService;
use App\Modules\Admin\Application\Services\Buddhist\BuddhistService;
use App\Modules\Admin\Application\Services\Comment\CommentService;
use App\Modules\Admin\Application\Services\EmailSubscriber\EmailSubscriberService;
use App\Modules\Admin\Application\Services\MemorialTablet\MemorialTabletService;
use App\Modules\Admin\Application\Services\Monastic\MonasticService;
use App\Modules\Admin\Application\Services\PrayerRequest\PrayerRequestService;
use App\Modules\Admin\Application\Services\Retreat\RetreatService;
use App\Modules\Admin\Application\Services\TempleEvent\TempleEventService;
use App\Modules\Admin\Application\Services\TempleMedia\TempleMediaService;
use App\Modules\Admin\Application\Services\TempleNews\TempleNewsService;
use App\Modules\Admin\Application\Services\TempleNewsCategory\TempleNewsCategoryService;
use App\Modules\Admin\Application\Services\User\UserService;
use App\Modules\Admin\Application\Services\VolunteerTeam\VolunteerTeamService;
use App\Modules\Admin\Domain\Entities\TempleNews as TempleNewsEntity;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Class DashboardController
 * Handles displaying main news & temple dashboard analytics, editorial metrics, and events calendar.
 */
class DashboardController extends Controller
{
    /**
     * DashboardController constructor.
     */
    public function __construct(
        protected BuddhistService $buddhistService,
        protected MonasticService $monasticService,
        protected EmailSubscriberService $emailSubscriberService,
        protected TempleEventService $templeEventService,
        protected RetreatService $retreatService,
        protected TempleNewsService $templeNewsService,
        protected TempleNewsCategoryService $templeNewsCategoryService,
        protected CommentService $commentService,
        protected TempleMediaService $templeMediaService,
        protected UserService $userService,
        protected ActivityLogService $activityLogService,
        protected VolunteerTeamService $volunteerTeamService,
        protected PrayerRequestService $prayerRequestService,
        protected MemorialTabletService $memorialTabletService,
        protected SiteTrafficService $siteTrafficService,
    ) {}

    /**
     * Render the admin dashboard with current temple and editorial metrics.
     */
    public function index(): Response
    {
        // 1. Fetch Core News & Editorial Data
        $allNews = $this->templeNewsService->getAll();
        $newsMetrics = $this->computeNewsMetrics($allNews);

        // 2. Fetch the most viewed news.
        $topViewedNews = $this->templeNewsService->getPaginated([
            'per_page' => 10,
            'sort_by' => 'view_count',
            'sort_dir' => 'desc',
        ]);

        // 3. Fetch counts used by the dashboard metric cards.
        $totalCategories = $this->templeNewsCategoryService->getTotalCategories();
        $totalVolunteerTeams = $this->volunteerTeamService->getTotalVolunteerTeams();
        $totalPrayerRequests = $this->prayerRequestService->getTotalPrayerRequests();
        $totalMemorialTablets = $this->memorialTabletService->getTotalMemorialTablets();

        // 4. Comments & Moderation
        $allComments = $this->commentService->getAll();
        $totalComments = count($allComments);
        $pendingCommentsCount = $this->countPendingComments($allComments);

        // 5. Media Assets
        $totalMedia = count($this->templeMediaService->getAll());

        // 6. Community & Subscribers
        $subscriberCounts = $this->emailSubscriberService->getCounts();
        $totalSubscribers = $subscriberCounts['active'] ?? 0;
        $totalBuddhists = $this->buddhistService->getTotalBuddhists();
        $totalMonastics = $this->monasticService->getTotalMonastics();

        // 7. Event and retreat totals
        $totalEvents = $this->templeEventService->getTotalEvents();
        $totalRetreats = $this->retreatService->getTotalRetreats();
        $rawEvents = $this->templeEventService->getAll();

        // 8. User & Buddhist registration statistics
        $allUsers = $this->userService->getAll();
        $rawBuddhists = $this->buddhistService->getAll();
        $userRegistrationData = $this->computeUserRegistrationChartData($allUsers, $rawBuddhists);

        // 9. Build Recent Activities feed
        $recentActivities = $this->buildRecentActivities($allNews, $allComments, $rawEvents);

        $toNewsRow = static fn (TempleNewsEntity $news): array => [
            'id' => $news->getId(),
            'title' => $news->getTitle(),
            'category' => $news->getCategoryName() ?: 'Chưa phân loại',
            'author' => $news->getCreatedName() ?: 'Ban biên tập',
            'status' => $news->getStatus(),
            'views' => $news->getViewCount(),
            'createdAt' => $news->getCreatedAt()?->toIso8601String(),
            'publishedAt' => $news->getPublishedAt()?->toIso8601String(),
            'detailUrl' => route('admin.temple-news.detail', $news->getId()),
        ];

        return Inertia::render('admin/dashboard/index', [
            'dashboard' => [
                'totalNews' => $newsMetrics['total'],
                'publishedNewsCount' => $newsMetrics['published'],
                'draftNewsCount' => $newsMetrics['draft'],
                'totalNewsViews' => $newsMetrics['views'],
                'averageViews' => $newsMetrics['average_views'],
                'totalShares' => $newsMetrics['shares'],
                'totalCategories' => $totalCategories,
                'totalComments' => $totalComments,
                'pendingCommentsCount' => $pendingCommentsCount,
                'totalMedia' => $totalMedia,
                'totalSubscribers' => $totalSubscribers,
                'totalBuddhists' => $totalBuddhists,
                'totalMonastics' => $totalMonastics,
                'totalVolunteerTeams' => $totalVolunteerTeams,
                'totalPrayerRequests' => $totalPrayerRequests,
                'totalMemorialTablets' => $totalMemorialTablets,
                'totalEvents' => $totalEvents,
                'totalRetreats' => $totalRetreats,
            ],
            'topNews' => $topViewedNews->getCollection()->map($toNewsRow)->values()->all(),
            'userRegistrationData' => $userRegistrationData,
            'siteTrafficData' => $this->siteTrafficService->getDashboardTrafficData(),
            'activityLogUrl' => route('admin.activity-log.index'),
            'quickActions' => $this->getQuickActions(),
            'recentActivities' => $recentActivities,
        ]);
    }

    /**
     * Compute aggregate metrics for news articles.
     */
    protected function computeNewsMetrics(array $allNews): array
    {
        $total = count($allNews);
        $published = 0;
        $draft = 0;
        $views = 0;
        $shares = 0;

        foreach ($allNews as $newsItem) {
            $status = strtolower((string) $newsItem->getStatus());
            if ($status === 'published') {
                $published++;
            } elseif ($status === 'draft') {
                $draft++;
            }

            $views += $newsItem->getViewCount();
            $shares += $newsItem->getShareCount();
        }

        return [
            'total' => $total,
            'published' => $published,
            'draft' => $draft,
            'views' => $views,
            'shares' => $shares,
            'average_views' => $total > 0 ? (int) round($views / $total) : 0,
        ];
    }

    /**
     * Count unapproved comments awaiting moderation.
     */
    protected function countPendingComments(array $allComments): int
    {
        $pending = 0;
        foreach ($allComments as $comment) {
            if (! $comment->getIsApproved()) {
                $pending++;
            }
        }

        return $pending;
    }

    /**
     * Build and sort the recent activities feed from logs, news, comments, and events.
     */
    protected function buildRecentActivities(array $allNews, array $allComments, array $rawEvents): array
    {
        $activities = [];

        try {
            $rawLogs = $this->activityLogService->getAll();
            foreach (array_slice($rawLogs, 0, 20) as $log) {
                $activities[] = [
                    'badge_label' => 'Hệ thống',
                    'title' => $log->getDescription() ?: 'Thực hiện tác vụ trong hệ thống',
                    'link' => route('admin.activity-log.index'),
                    'user_name' => 'Quản trị viên',
                    'time' => $log->getCreatedAt() ?: now(),
                ];
            }
        } catch (\Throwable) {
            // Graceful fallback
        }

        foreach (array_slice($allNews, 0, 10) as $newsItem) {
            $activities[] = [
                'badge_label' => 'Tin tức',
                'title' => 'Đăng tải bài viết: '.$newsItem->getTitle(),
                'link' => route('admin.temple-news.detail', $newsItem->getId()),
                'user_name' => $newsItem->getCreatedName() ?: 'Ban Biên Tập',
                'time' => $newsItem->getCreatedAt() ?: now(),
            ];
        }

        foreach (array_slice($allComments, 0, 8) as $comment) {
            $activities[] = [
                'badge_label' => 'Bình luận',
                'title' => 'Độc giả gửi bình luận: "'.Str::limit($comment->getContent() ?: '', 45).'"',
                'link' => route('admin.comment.list'),
                'user_name' => $comment->getCreatedName() ?: 'Phật tử độc giả',
                'time' => $comment->getCreatedAt() ?: now(),
            ];
        }

        foreach (array_slice($rawEvents, 0, 6) as $event) {
            if ($event->getCreatedAt()) {
                $activities[] = [
                    'badge_label' => 'Sự kiện',
                    'title' => 'Lên lịch sự kiện Phật sự: '.$event->getTitle(),
                    'link' => route('admin.temple-event.detail', $event->getId()),
                    'user_name' => 'Ban Trị Sự',
                    'time' => $event->getCreatedAt(),
                ];
            }
        }

        usort($activities, static function (array $a, array $b): int {
            $tA = $a['time'] instanceof Carbon ? $a['time']->timestamp : 0;
            $tB = $b['time'] instanceof Carbon ? $b['time']->timestamp : 0;

            return $tB <=> $tA;
        });

        return array_map(static fn (array $activity): array => [
            'type' => $activity['badge_label'],
            'title' => $activity['title'],
            'userName' => $activity['user_name'],
            'timeAgo' => ($activity['time'] instanceof Carbon) ? $activity['time']->diffForHumans() : 'Vừa xong',
            'href' => $activity['link'] ?? null,
        ], array_slice($activities, 0, 15));
    }

    /**
     * Return quick action links for the dashboard.
     */
    protected function getQuickActions(): array
    {
        return [
            [
                'key' => 'history',
                'label' => 'Lịch sử hình thành',
                'href' => route('admin.temple-history-timeline.list'),
            ],
            [
                'key' => 'abbot',
                'label' => 'Tiểu sử trụ trì',
                'href' => route('admin.temple-abbot.create'),
            ],
            [
                'key' => 'event',
                'label' => 'Sự kiện & Lễ hội',
                'href' => route('admin.temple-event.create'),
            ],
            [
                'key' => 'news',
                'label' => 'Tin tức/Bài viết',
                'href' => route('admin.temple-news.create'),
            ],
            [
                'key' => 'scripture',
                'label' => 'Tài liệu/Kinh sách',
                'href' => route('admin.temple-scripture.create'),
            ],
            [
                'key' => 'user',
                'label' => 'Người dùng',
                'href' => route('admin.user.create'),
            ],
        ];
    }

    /**
     * Compute user and buddhist registration analytics for multiple time intervals (7d, 30d, 90d, 1y).
     */
    protected function computeUserRegistrationChartData(array $allUsers, array $allBuddhists): array
    {
        $now = now();

        $usersByDay = [];
        $activeCount = 0;
        $verifiedCount = 0;

        foreach ($allUsers as $user) {
            $created = $user->getCreatedAt();
            if ($created) {
                $dayKey = $created->format('d-m-Y');
                $usersByDay[$dayKey] = ($usersByDay[$dayKey] ?? 0) + 1;
            }
            if ($user->getUserStatus()) {
                $activeCount++;
            }
            if ($user->getEmailVerifiedAt()) {
                $verifiedCount++;
            }
        }

        $buddhistsByDay = [];
        foreach ($allBuddhists as $buddhist) {
            $created = $buddhist->getCreatedAt();
            if ($created) {
                $dayKey = $created->format('d-m-Y');
                $buddhistsByDay[$dayKey] = ($buddhistsByDay[$dayKey] ?? 0) + 1;
            }
        }

        $totalUsers = count($allUsers);
        $activeRate = $totalUsers > 0 ? round(($activeCount / $totalUsers) * 100, 1) : 100;
        $verifiedRate = $totalUsers > 0 ? round(($verifiedCount / $totalUsers) * 100, 1) : 100;

        // 1. Last 7 Days (day-by-day)
        $labels7d = [];
        $seriesUsers7d = [];
        $seriesBuddhists7d = [];
        $total7dUsers = 0;
        $total7dBuddhists = 0;

        for ($i = 6; $i >= 0; $i--) {
            $date = $now->copy()->subDays($i);
            $dayKey = $date->format('d-m-Y');
            $label = $date->format('d/m');
            $uCount = $usersByDay[$dayKey] ?? 0;
            $bCount = $buddhistsByDay[$dayKey] ?? 0;

            $labels7d[] = $label;
            $seriesUsers7d[] = $uCount;
            $seriesBuddhists7d[] = $bCount;
            $total7dUsers += $uCount;
            $total7dBuddhists += $bCount;
        }

        // 2. Last 30 Days (6 intervals of 5 days) & 3. Last 90 Days (6 intervals of 15 days)
        $chart30d = $this->aggregateIntervalBuckets($now, $usersByDay, $buddhistsByDay, 6, 5);
        $chart90d = $this->aggregateIntervalBuckets($now, $usersByDay, $buddhistsByDay, 6, 15);

        // 4. Last 1 Year (12 months)
        $labels1y = [];
        $seriesUsers1y = [];
        $seriesBuddhists1y = [];
        $total1yUsers = 0;
        $total1yBuddhists = 0;

        for ($i = 11; $i >= 0; $i--) {
            $monthDate = $now->copy()->subMonths($i);
            $label = 'T'.$monthDate->format('m/y');

            $uCount = 0;
            $bCount = 0;
            $startOfMonth = $monthDate->copy()->startOfMonth();
            $endOfMonth = $monthDate->copy()->endOfMonth();
            for ($d = $startOfMonth->copy(); $d->lte($endOfMonth); $d->addDay()) {
                $key = $d->format('d-m-Y');
                $uCount += ($usersByDay[$key] ?? 0);
                $bCount += ($buddhistsByDay[$key] ?? 0);
            }

            $labels1y[] = $label;
            $seriesUsers1y[] = $uCount;
            $seriesBuddhists1y[] = $bCount;
            $total1yUsers += $uCount;
            $total1yBuddhists += $bCount;
        }

        return [
            'chart' => [
                '7d' => [
                    'categories' => $labels7d,
                    'users' => $seriesUsers7d,
                    'buddhists' => $seriesBuddhists7d,
                    'total_users' => $total7dUsers,
                    'total_buddhists' => $total7dBuddhists,
                    'avg' => round($total7dUsers / 7, 1),
                ],
                '30d' => $chart30d,
                '90d' => $chart90d,
                '1y' => [
                    'categories' => $labels1y,
                    'users' => $seriesUsers1y,
                    'buddhists' => $seriesBuddhists1y,
                    'total_users' => $total1yUsers,
                    'total_buddhists' => $total1yBuddhists,
                    'avg' => round($total1yUsers / 12, 1),
                ],
            ],
            'summary' => [
                'total_users' => $totalUsers,
                'this_week' => $total7dUsers,
                'this_month' => $chart30d['total_users'],
                'active_rate' => $activeRate,
                'verified_rate' => $verifiedRate,
            ],
        ];
    }

    /**
     * Aggregate daily user and buddhist counts into equal-sized day buckets.
     */
    protected function aggregateIntervalBuckets(
        Carbon $now,
        array $usersByDay,
        array $buddhistsByDay,
        int $bucketCount,
        int $daysPerBucket
    ): array {
        $labels = [];
        $seriesUsers = [];
        $seriesBuddhists = [];
        $totalUsers = 0;
        $totalBuddhists = 0;

        for ($i = $bucketCount - 1; $i >= 0; $i--) {
            $startDate = $now->copy()->subDays(($i + 1) * $daysPerBucket - 1);
            $endDate = $now->copy()->subDays($i * $daysPerBucket);
            $label = $startDate->format('d/m').' - '.$endDate->format('d/m');

            $uCount = 0;
            $bCount = 0;
            for ($d = $startDate->copy(); $d->lte($endDate); $d->addDay()) {
                $key = $d->format('d-m-Y');
                $uCount += ($usersByDay[$key] ?? 0);
                $bCount += ($buddhistsByDay[$key] ?? 0);
            }

            $labels[] = $label;
            $seriesUsers[] = $uCount;
            $seriesBuddhists[] = $bCount;
            $totalUsers += $uCount;
            $totalBuddhists += $bCount;
        }

        $totalDays = $bucketCount * $daysPerBucket;

        return [
            'categories' => $labels,
            'users' => $seriesUsers,
            'buddhists' => $seriesBuddhists,
            'total_users' => $totalUsers,
            'total_buddhists' => $totalBuddhists,
            'avg' => round($totalUsers / $totalDays, 1),
        ];
    }
}
