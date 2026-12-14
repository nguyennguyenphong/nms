<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Dashboard;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\Admin\Application\Services\Analytics\SiteTrafficService;
use App\Modules\Admin\Application\Services\Dashboard\DashboardAnalyticsService;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Handles displaying main news & temple dashboard analytics.
 */
class DashboardController extends Controller
{
    public function __construct(
        protected DashboardAnalyticsService $dashboardAnalyticsService,
        protected SiteTrafficService $siteTrafficService,
    ) {}

    /**
     * Render the admin dashboard with immediate KPI summary and deferred analytics/feeds.
     */
    public function index(): Response
    {
        return Inertia::render('admin/dashboard/index', [
            'dashboard' => $this->dashboardAnalyticsService->getSummaryMetrics(),
            'activityLogUrl' => route('admin.activity-log.index'),
            'siteTrafficData' => Inertia::defer(
                fn (): array => $this->siteTrafficService->getDashboardTrafficData(),
                'charts',
            ),
            'userRegistrationData' => Inertia::defer(
                fn (): array => $this->dashboardAnalyticsService->getUserRegistrationData(),
                'charts',
            ),
            'emailSubscriberData' => Inertia::defer(
                fn (): array => $this->dashboardAnalyticsService->getEmailSubscriberData(),
                'charts',
            ),
            'topNews' => Inertia::defer(
                fn (): array => $this->dashboardAnalyticsService->getTopViewedNews(),
                'feeds',
            ),
            'recentActivities' => Inertia::defer(
                fn (): array => $this->dashboardAnalyticsService->getRecentActivities(),
                'feeds',
            ),
        ]);
    }
}
