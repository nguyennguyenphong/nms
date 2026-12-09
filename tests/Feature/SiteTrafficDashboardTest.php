<?php

use App\Models\DailyVisitStat;
use App\Models\User;
use App\Modules\Admin\Application\Services\Analytics\SiteTrafficService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

test('public visit tracking records unique visitors and pageviews while ignoring bots and admin routes', function () {
    $service = app(SiteTrafficService::class);

    // Passive public visit 1 (same visitor twice -> 1 unique, 2 pageviews)
    $service->recordVisit('visitor-hash-1', now());
    $service->recordVisit('visitor-hash-1', now());

    // Passive public visit 2 (different visitor -> 2 unique, 3 pageviews)
    $service->recordVisit('visitor-hash-2', now());

    $todayStat = DailyVisitStat::query()->where('stat_date', now()->toDateString())->first();
    expect($todayStat)->not->toBeNull()
        ->and($todayStat->unique_visitors)->toBe(2)
        ->and($todayStat->pageviews)->toBe(3)
        ->and($service->getOnlineCount())->toBe(2);

    // Bot request to public URL should not increment stats
    $this->withHeader('User-Agent', 'Googlebot/2.1 (+http://www.google.com/bot.html)')
        ->get('/');

    $todayStat->refresh();
    expect($todayStat->pageviews)->toBe(3);

    // Admin dashboard request should not increment public visitor stats
    $admin = User::factory()->create();
    $this->actingAs($admin, 'admin')
        ->withHeader('User-Agent', 'Mozilla/5.0')
        ->get(route('admin.dashboard.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/dashboard/index')
            ->loadDeferredProps('charts', fn (Assert $reload) => $reload
                ->where('siteTrafficData.summary.online_now', 2)
                ->where('siteTrafficData.summary.today_visitors', 2)
                ->where('siteTrafficData.summary.today_pageviews', 3)
                ->has('siteTrafficData.chart.7d.categories', 7)
                ->has('siteTrafficData.chart.30d.categories', 30)
                ->has('siteTrafficData.chart.90d.categories', 90)
                ->has('siteTrafficData.chart.1y.categories', 12)
            )
        );

    $todayStat->refresh();
    expect($todayStat->pageviews)->toBe(3);
});
