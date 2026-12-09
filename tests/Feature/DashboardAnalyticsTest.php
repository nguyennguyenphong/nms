<?php

use App\Models\EmailSubscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

test('dashboard renders immediate summary metrics and deferred charts and feeds', function () {
    $admin = User::factory()->create(['is_active' => true]);

    EmailSubscriber::query()->create([
        'email' => 'active1@example.com',
        'name' => 'Active Subscriber 1',
        'subscription_type' => 'all',
        'frequency' => 'weekly',
        'status' => 'active',
        'subscribed_at' => now(),
    ]);

    EmailSubscriber::query()->create([
        'email' => 'pending1@example.com',
        'name' => 'Pending Subscriber',
        'subscription_type' => 'news',
        'frequency' => 'daily',
        'status' => 'pending',
        'subscribed_at' => now()->subDays(2),
    ]);

    EmailSubscriber::query()->create([
        'email' => 'unsub1@example.com',
        'name' => 'Unsubscribed User',
        'subscription_type' => 'events',
        'frequency' => 'monthly',
        'status' => 'unsubscribed',
        'subscribed_at' => now()->subDays(10),
        'unsubscribed_at' => now(),
    ]);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.dashboard.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/dashboard/index')
            ->where('dashboard.totalSubscribers', 1)
            ->has('activityLogUrl')
            ->missing('quickActions')
            ->loadDeferredProps('charts', fn (Assert $reload) => $reload
                ->where('emailSubscriberData.summary.total', 3)
                ->where('emailSubscriberData.summary.active', 1)
                ->where('emailSubscriberData.summary.pending', 1)
                ->where('emailSubscriberData.summary.unsubscribed', 1)
                ->where('emailSubscriberData.chart.7d.total_subscribed', 2)
                ->where('emailSubscriberData.chart.7d.total_unsubscribed', 1)
                ->has('emailSubscriberData.chart.7d.categories', 7)
                ->has('emailSubscriberData.chart.30d.categories', 6)
                ->has('emailSubscriberData.chart.90d.categories', 6)
                ->has('emailSubscriberData.chart.1y.categories', 12)
                ->where('userRegistrationData.summary.total_users', 1)
                ->has('userRegistrationData.chart.7d.categories', 7)
            )
            ->loadDeferredProps('feeds', fn (Assert $reload) => $reload
                ->has('topNews')
                ->has('recentActivities')
            )
        );
});
