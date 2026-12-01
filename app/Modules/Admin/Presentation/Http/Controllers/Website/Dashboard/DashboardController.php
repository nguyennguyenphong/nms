<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Dashboard;

use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;
use App\Modules\Admin\Application\Services\Buddhist\BuddhistService;
use App\Modules\Admin\Application\Services\Comment\CommentService;
use App\Modules\Admin\Application\Services\DonationFund\DonationFundService;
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
use App\Http\Controllers\Controller;
use Illuminate\View\View;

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
        protected DonationFundService $donationFundService,
        protected PrayerRequestService $prayerRequestService,
        protected MemorialTabletService $memorialTabletService,
        protected VolunteerTeamService $volunteerTeamService
    ) {}

    /**
     * Render the admin dashboard view with comprehensive news metrics, charts, and editorial workflows.
     *
     * @return View
     */
    public function index()
    {
        // 1. Fetch Core News & Editorial Data
        $allNews = $this->templeNewsService->getAll();
        $totalNews = count($allNews);

        $publishedNewsCount = 0;
        $draftNewsCount = 0;
        $totalNewsViews = 0;
        $totalShares = 0;
        $totalLikes = 0;
        $rawCategoryCounts = [];

        foreach ($allNews as $newsItem) {
            $status = strtolower((string) $newsItem->getStatus());
            if ($status === 'published') {
                $publishedNewsCount++;
            } elseif ($status === 'draft') {
                $draftNewsCount++;
            }

            $totalNewsViews += $newsItem->getViewCount();
            $totalShares += $newsItem->getShareCount();
            $totalLikes += $newsItem->getLikeCount();

            $categoryName = $newsItem->getCategoryName() ?: 'Tin Phật sự chung';
            $rawCategoryCounts[$categoryName] = ($rawCategoryCounts[$categoryName] ?? 0) + 1;
        }

        $avgViews = $totalNews > 0 ? (int) round($totalNewsViews / $totalNews) : 0;

        // 2. Fetch Top Viewed News (Trending reads) & Latest News
        $topViewedNews = $this->templeNewsService->getPaginated([
            'per_page' => 10,
            'sort_by' => 'view_count',
            'sort_dir' => 'desc',
        ]);

        $latestNews = $this->templeNewsService->getPaginated([
            'per_page' => 6,
            'sort_by' => 'created_at',
            'sort_dir' => 'desc',
        ]);

        // 3. Fetch News Categories & Performance
        $categories = $this->templeNewsCategoryService->getAll();
        $totalCategories = count($categories);

        // Build category distribution data for Donut Chart
        $categoryChartLabels = [];
        $categoryChartSeries = [];
        $categoryStats = [];

        if (! empty($rawCategoryCounts)) {
            arsort($rawCategoryCounts);
            foreach ($rawCategoryCounts as $catName => $count) {
                $percent = $totalNews > 0 ? round(($count / $totalNews) * 100, 1) : 0;
                $categoryChartLabels[] = $catName;
                $categoryChartSeries[] = (int) $count;
                $categoryStats[] = [
                    'name' => $catName,
                    'count' => $count,
                    'percent' => $percent,
                ];
            }
        } else {
            // Sensible defaults if news database is fresh
            $defaultCategories = ['Tin Phật sự', 'Hoạt động Từ thiện', 'Phật học & Đời sống', 'Pháp âm - Giảng kinh', 'Thông báo Tự viện'];
            foreach ($defaultCategories as $catName) {
                $categoryChartLabels[] = $catName;
                $categoryChartSeries[] = 0;
                $categoryStats[] = [
                    'name' => $catName,
                    'count' => 0,
                    'percent' => 0,
                ];
            }
        }

        // 4. Comments & Moderation
        $allComments = $this->commentService->getAll();
        $totalComments = count($allComments);
        $pendingCommentsCount = 0;
        foreach ($allComments as $c) {
            if (! $c->getIsApproved()) {
                $pendingCommentsCount++;
            }
        }
        $recentComments = array_slice($allComments, 0, 5);

        // 5. Media Assets
        $allMedia = $this->templeMediaService->getAll();
        $totalMedia = count($allMedia);

        // 6. Community & Subscribers
        $subscriberCounts = $this->emailSubscriberService->getCounts();
        $totalSubscribers = $subscriberCounts['active'] ?? 0;
        $totalBuddhists = $this->buddhistService->getTotalBuddhists();
        $totalMonastics = $this->monasticService->getTotalMonastics();

        // 7. Events & Retreats Calendar
        $totalEvents = $this->templeEventService->getTotalEvents();
        $totalRetreats = $this->retreatService->getTotalRetreats();
        $rawEvents = $this->templeEventService->getAll();
        $rawRetreats = $this->retreatService->getAll();

        $calendarEvents = [];
        foreach ($rawEvents as $event) {
            if ($event->getStartDate()) {
                $calendarEvents[] = [
                    'id' => 'event-'.$event->getCode(),
                    'title' => '🌸 [Sự kiện] '.$event->getTitle(),
                    'start' => $event->getStartDate()->toIso8601String(),
                    'end' => $event->getEndDate() ? $event->getEndDate()->toIso8601String() : null,
                    'color' => '#206bc4',
                    'url' => route('admin.temple-event.detail', $event->getCode()),
                ];
            }
        }

        foreach ($rawRetreats as $retreat) {
            if ($retreat->getStartTime()) {
                $calendarEvents[] = [
                    'id' => 'retreat-'.$retreat->getCode(),
                    'title' => '☸️ [Khóa tu] '.$retreat->getRetreatName(),
                    'start' => $retreat->getStartTime()->toIso8601String(),
                    'end' => $retreat->getEndTime() ? $retreat->getEndTime()->toIso8601String() : null,
                    'color' => '#2fb344',
                    'url' => route('admin.retreat.edit', $retreat->getCode()),
                ];
            }
        }

        // 8. Donation funds
        $donationFunds = $this->donationFundService->getPaginated([
            'per_page' => 4,
        ]);

        // 9. Other temple metrics
        $totalPrayerRequests = count($this->prayerRequestService->getAll());
        $totalMemorialTablets = count($this->memorialTabletService->getAll());
        $totalVolunteerTeams = count($this->volunteerTeamService->getAll());

        // 10. User & Buddhist registration statistics
        $allUsers = $this->userService->getAll();
        $userRegistrationData = $this->computeUserRegistrationChartData($allUsers, $rawBuddhists = $this->buddhistService->getAll());

        // 11. Member ratio statistics
        $memberRatioData = [
            'labels' => ['Phật tử quy y', 'Tăng chúng', 'Tình nguyện viên', 'Độc giả nhận tin'],
            'series' => [(int) $totalBuddhists, (int) $totalMonastics, (int) $totalVolunteerTeams, (int) $totalSubscribers],
            'total' => (int) $totalBuddhists + (int) $totalMonastics + (int) $totalVolunteerTeams + (int) $totalSubscribers,
            'details' => [
                [
                    'label' => 'Phật tử quy y',
                    'count' => (int) $totalBuddhists,
                    'color' => '#206bc4',
                    'icon' => 'bi-people',
                ],
                [
                    'label' => 'Tăng chúng',
                    'count' => (int) $totalMonastics,
                    'color' => '#2fb344',
                    'icon' => 'bi-person-workspace',
                ],
                [
                    'label' => 'Tình nguyện viên',
                    'count' => (int) $totalVolunteerTeams,
                    'color' => '#f59e0b',
                    'icon' => 'bi-heart-pulse',
                ],
                [
                    'label' => 'Độc giả nhận tin',
                    'count' => (int) $totalSubscribers,
                    'color' => '#06b6d4',
                    'icon' => 'bi-envelope-check',
                ],
            ],
        ];

        // 12. Build Recent Activities feed
        $activities = [];

        try {
            $rawLogs = $this->activityLogService->getAll();
            foreach (array_slice($rawLogs, 0, 20) as $log) {
                $activities[] = [
                    'icon' => match ($log->getAction()) {
                        'create' => 'bi-plus-circle',
                        'update' => 'bi-pencil-square',
                        'delete' => 'bi-trash',
                        default => 'bi-activity',
                    },
                    'color_class' => match ($log->getAction()) {
                        'create' => 'bg-success-subtle text-success',
                        'update' => 'bg-primary-subtle text-primary',
                        'delete' => 'bg-danger-subtle text-danger',
                        default => 'bg-info-subtle text-info',
                    },
                    'badge_label' => 'Hệ thống',
                    'title' => $log->getDescription() ?: 'Thực hiện tác vụ trong hệ thống',
                    'link' => route('admin.activity-log.index'),
                    'user_name' => 'Quản trị viên',
                    'time' => $log->getCreatedAt() ?: now(),
                ];
            }
        } catch (\Throwable $e) {
            // Graceful fallback
        }

        foreach (array_slice($allNews, 0, 10) as $n) {
            $activities[] = [
                'icon' => 'bi-newspaper',
                'color_class' => 'bg-primary-subtle text-primary',
                'badge_label' => 'Tin tức',
                'title' => 'Đăng tải bài viết: ' . $n->getTitle(),
                'link' => route('admin.temple-news.detail', $n->getCode()),
                'user_name' => $n->getCreatedName() ?: 'Ban Biên Tập',
                'time' => $n->getCreatedAt() ?: now(),
            ];
        }

        foreach (array_slice($allComments, 0, 8) as $cm) {
            $activities[] = [
                'icon' => 'bi-chat-dots',
                'color_class' => 'bg-warning-subtle text-warning-emphasis',
                'badge_label' => 'Bình luận',
                'title' => 'Độc giả gửi bình luận: "' . \Illuminate\Support\Str::limit($cm->getContent() ?: '', 45) . '"',
                'link' => route('admin.comment.list'),
                'user_name' => $cm->getCreatedName() ?: 'Phật tử độc giả',
                'time' => $cm->getCreatedAt() ?: now(),
            ];
        }

        foreach (array_slice($rawEvents, 0, 6) as $ev) {
            if ($ev->getCreatedAt()) {
                $activities[] = [
                    'icon' => 'bi-calendar-event',
                    'color_class' => 'bg-success-subtle text-success',
                    'badge_label' => 'Sự kiện',
                    'title' => 'Lên lịch sự kiện Phật sự: ' . $ev->getTitle(),
                    'link' => route('admin.temple-event.detail', $ev->getCode()),
                    'user_name' => 'Ban Trị Sự',
                    'time' => $ev->getCreatedAt(),
                ];
            }
        }

        usort($activities, function ($a, $b) {
            $tA = $a['time'] instanceof \Carbon\Carbon ? $a['time']->timestamp : 0;
            $tB = $b['time'] instanceof \Carbon\Carbon ? $b['time']->timestamp : 0;
            return $tB <=> $tA;
        });

        $recentActivities = array_map(function ($item) {
            $item['time_ago'] = ($item['time'] instanceof \Carbon\Carbon) ? $item['time']->diffForHumans() : 'Vừa xong';
            return $item;
        }, array_slice($activities, 0, 15));

        return view('pages.admin.dashboard.index', [
            // Core News metrics
            'totalNews' => $totalNews,
            'publishedNewsCount' => $publishedNewsCount,
            'draftNewsCount' => $draftNewsCount,
            'totalNewsViews' => $totalNewsViews,
            'avgViews' => $avgViews,
            'totalShares' => $totalShares,
            'totalLikes' => $totalLikes,
            'topViewedNews' => $topViewedNews,
            'top10News' => $topViewedNews,
            'latestNews' => $latestNews,
            // Categories
            'totalCategories' => $totalCategories,
            'categoryStats' => $categoryStats,
            'categoryChartLabels' => $categoryChartLabels,
            'categoryChartSeries' => $categoryChartSeries,
            // Comments & Media
            'totalComments' => $totalComments,
            'pendingCommentsCount' => $pendingCommentsCount,
            'recentComments' => $recentComments,
            'totalMedia' => $totalMedia,
            // Subscribers & Community
            'totalSubscribers' => $totalSubscribers,
            'totalBuddhists' => $totalBuddhists,
            'totalMonastics' => $totalMonastics,
            // User Registrations Analytics
            'userRegistrationData' => $userRegistrationData,
            'memberRatioData' => $memberRatioData,
            'recentActivities' => $recentActivities,
            // Events & Calendar
            'totalEvents' => $totalEvents,
            'totalRetreats' => $totalRetreats,
            'calendarEvents' => $calendarEvents,
            // Funds & Others
            'donationFunds' => $donationFunds,
            'totalPrayerRequests' => $totalPrayerRequests,
            'totalMemorialTablets' => $totalMemorialTablets,
            'totalVolunteerTeams' => $totalVolunteerTeams,
        ]);
    }

    /**
     * Compute user and buddhist registration analytics for multiple time intervals (7d, 30d, 90d, 1y).
     *
     * @param array $allUsers
     * @param array $allBuddhists
     * @return array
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
                $dayKey = $created->format('Y-m-d');
                $usersByDay[$dayKey] = ($usersByDay[$dayKey] ?? 0) + 1;
            }
            if ($user->getUserStatus() === 1) {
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
                $dayKey = $created->format('Y-m-d');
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
            $dayKey = $date->format('Y-m-d');
            $label = $date->format('d/m');
            $uCount = $usersByDay[$dayKey] ?? 0;
            $bCount = $buddhistsByDay[$dayKey] ?? 0;

            $labels7d[] = $label;
            $seriesUsers7d[] = $uCount;
            $seriesBuddhists7d[] = $bCount;
            $total7dUsers += $uCount;
            $total7dBuddhists += $bCount;
        }

        // 2. Last 30 Days (6 intervals of 5 days)
        $labels30d = [];
        $seriesUsers30d = [];
        $seriesBuddhists30d = [];
        $total30dUsers = 0;
        $total30dBuddhists = 0;

        for ($i = 5; $i >= 0; $i--) {
            $startDate = $now->copy()->subDays(($i + 1) * 5 - 1);
            $endDate = $now->copy()->subDays($i * 5);
            $label = $startDate->format('d/m') . ' - ' . $endDate->format('d/m');

            $uCount = 0;
            $bCount = 0;
            for ($d = $startDate->copy(); $d->lte($endDate); $d->addDay()) {
                $key = $d->format('Y-m-d');
                $uCount += ($usersByDay[$key] ?? 0);
                $bCount += ($buddhistsByDay[$key] ?? 0);
            }

            $labels30d[] = $label;
            $seriesUsers30d[] = $uCount;
            $seriesBuddhists30d[] = $bCount;
            $total30dUsers += $uCount;
            $total30dBuddhists += $bCount;
        }

        // 3. Last 90 Days (6 intervals of 15 days)
        $labels90d = [];
        $seriesUsers90d = [];
        $seriesBuddhists90d = [];
        $total90dUsers = 0;
        $total90dBuddhists = 0;

        for ($i = 5; $i >= 0; $i--) {
            $startDate = $now->copy()->subDays(($i + 1) * 15 - 1);
            $endDate = $now->copy()->subDays($i * 15);
            $label = $startDate->format('d/m') . ' - ' . $endDate->format('d/m');

            $uCount = 0;
            $bCount = 0;
            for ($d = $startDate->copy(); $d->lte($endDate); $d->addDay()) {
                $key = $d->format('Y-m-d');
                $uCount += ($usersByDay[$key] ?? 0);
                $bCount += ($buddhistsByDay[$key] ?? 0);
            }

            $labels90d[] = $label;
            $seriesUsers90d[] = $uCount;
            $seriesBuddhists90d[] = $bCount;
            $total90dUsers += $uCount;
            $total90dBuddhists += $bCount;
        }

        // 4. Last 1 Year (12 months)
        $labels1y = [];
        $seriesUsers1y = [];
        $seriesBuddhists1y = [];
        $total1yUsers = 0;
        $total1yBuddhists = 0;

        for ($i = 11; $i >= 0; $i--) {
            $monthDate = $now->copy()->subMonths($i);
            $label = 'T' . $monthDate->format('m/y');

            $uCount = 0;
            $bCount = 0;
            $startOfMonth = $monthDate->copy()->startOfMonth();
            $endOfMonth = $monthDate->copy()->endOfMonth();
            for ($d = $startOfMonth->copy(); $d->lte($endOfMonth); $d->addDay()) {
                $key = $d->format('Y-m-d');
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
                '30d' => [
                    'categories' => $labels30d,
                    'users' => $seriesUsers30d,
                    'buddhists' => $seriesBuddhists30d,
                    'total_users' => $total30dUsers,
                    'total_buddhists' => $total30dBuddhists,
                    'avg' => round($total30dUsers / 30, 1),
                ],
                '90d' => [
                    'categories' => $labels90d,
                    'users' => $seriesUsers90d,
                    'buddhists' => $seriesBuddhists90d,
                    'total_users' => $total90dUsers,
                    'total_buddhists' => $total90dBuddhists,
                    'avg' => round($total90dUsers / 90, 1),
                ],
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
                'this_month' => $total30dUsers,
                'active_rate' => $activeRate,
                'verified_rate' => $verifiedRate,
            ],
        ];
    }
}
