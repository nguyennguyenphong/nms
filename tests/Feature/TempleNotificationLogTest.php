<?php

use App\Models\EmailSubscriber;
use App\Models\TempleNotificationCampaign;
use App\Models\TempleNotificationCategory;
use App\Models\TempleNotificationLog;
use App\Models\TempleNotificationTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');

    $this->category = TempleNotificationCategory::create([
        'notification_category_name' => 'Tin tức Phật sự',
        'description' => 'Danh mục tin tức',
        'is_active' => true,
        'display_order' => 1,
    ]);

    $this->template = TempleNotificationTemplate::factory()->create([
        'name' => 'Mẫu Email',
        'channel' => 'email',
        'is_active' => true,
    ]);

    $this->campaign = TempleNotificationCampaign::create([
        'notification_category_id' => $this->category->id,
        'template_id' => $this->template->id,
        'title' => 'Chiến dịch Vu Lan',
        'channel' => 'email',
        'target_type' => 'all_subscribers',
        'schedule_type' => 'immediate',
        'status' => 'completed',
    ]);

    $this->subscriber = EmailSubscriber::create([
        'email' => 'phattu@example.com',
        'status' => 'subscribed',
    ]);
});

test('inertia index, detail, confirmDelete, and destroy work for notification logs', function () {
    $log = TempleNotificationLog::create([
        'campaign_id' => $this->campaign->id,
        'subscriber_id' => $this->subscriber->id,
        'recipient_email' => 'phattu@example.com',
        'channel' => 'email',
        'subject' => 'Thư mời lễ Vu Lan',
        'content' => 'Nội dung thông báo chi tiết.',
        'status' => 'delivered',
        'sent_at' => now(),
        'delivered_at' => now(),
    ]);

    $this->get(route('admin.temple-notification-log.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/temple-notification-log/index')
            ->has('logs.data', 1)
            ->where('totalLogs', 1)
            ->where('totalDelivered', 1)
            ->where('filters.sortBy', 'updatedAt')
        );

    $this->get(route('admin.temple-notification-log.detail', $log->id))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/temple-notification-log/show')
            ->where('item.id', $log->id)
            ->where('item.recipient_email', 'phattu@example.com')
            ->where('item.campaign_title', 'Chiến dịch Vu Lan')
        );

    $this->get(route('admin.temple-notification-log.confirmDelete', $log->id))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/temple-notification-log/delete')
            ->where('item.id', $log->id)
        );

    $this->delete(route('admin.temple-notification-log.delete', $log->id))
        ->assertRedirect(route('admin.temple-notification-log.index'))
        ->assertSessionHas('type', 'success');

    expect(TempleNotificationLog::find($log->id))->toBeNull();
});

test('log index returns structured JSON datatable response with search', function () {
    TempleNotificationLog::create([
        'campaign_id' => $this->campaign->id,
        'subscriber_id' => $this->subscriber->id,
        'recipient_email' => 'searchme@example.com',
        'channel' => 'email',
        'subject' => 'Tìm kiếm nhật ký',
        'status' => 'sent',
        'sent_at' => now(),
    ]);

    $response = $this->getJson(route('admin.temple-notification-log.index', [
        'search' => 'searchme@example.com',
        'per_page' => 25,
    ]));

    $response->assertOk()
        ->assertJsonStructure([
            'success',
            'data' => [[
                'id',
                'campaign_id',
                'campaign_title',
                'recipient_email',
                'channel_label',
                'status_label',
                'detail_url',
            ]],
            'meta' => ['current_page', 'per_page', 'total', 'last_page'],
            'recordsTotal',
            'recordsFiltered',
        ]);

    expect($response->json('meta.total'))->toBe(1)
        ->and($response->json('data.0.recipient_email'))->toBe('searchme@example.com');
});
