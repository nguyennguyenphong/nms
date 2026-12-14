<?php

use App\Models\ActivityLog;
use App\Models\Buddhist;
use App\Models\EmailSubscriber;
use App\Models\Role;
use App\Models\TempleNotificationCampaign;
use App\Models\TempleNotificationCategory;
use App\Models\TempleNotificationLog;
use App\Models\TempleNotificationTemplate;
use App\Models\User;
use App\Modules\Admin\Application\Services\TempleNotificationCampaign\TempleNotificationCampaignService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');

    $this->category = TempleNotificationCategory::create([
        'notification_category_name' => 'Tin Tức Phật Sự',
        'description' => 'Danh mục tin tức phật sự',
        'is_active' => true,
        'display_order' => 1,
    ]);

    $this->template = TempleNotificationTemplate::create([
        'name' => 'Template Test',
        'subject' => 'Tiêu đề thông báo',
        'channel' => 'email',
        'email_content' => 'Nội dung thông báo test',
        'is_active' => true,
    ]);
});

test('index page lists campaigns successfully', function () {
    TempleNotificationCampaign::create([
        'notification_category_id' => $this->category->id,
        'template_id' => $this->template->id,
        'title' => 'Chiến dịch Vu Lan 2026',
        'channel' => 'email',
        'target_type' => 'all_subscribers',
        'schedule_type' => 'immediate',
        'status' => 'draft',
    ]);

    $response = $this->get(route('admin.temple-notification-campaign.index'));

    $response->assertStatus(200);
    $response->assertSee('Chiến dịch Vu Lan 2026');
})->group('legacy-blade');

test('create page renders successfully', function () {
    $response = $this->get(route('admin.temple-notification-campaign.create'));

    $response->assertStatus(200);
    $response->assertSee('Tin Tức Phật Sự');
    $response->assertSee('Template Test');
    $response->assertSee('data-editor-mode="full"', false);
    $response->assertSee('data-max-images="3"', false);
    $response->assertSee('data-max-image-size-bytes="10485760"', false);
    $response->assertSee('JPEG, JPG, PNG, GIF, WebP');
    $response->assertSee('name="template_id"', false);
    $response->assertSee('id="campaign-channel" class="form-select" disabled x-bind:value="channel"', false);
    expect(preg_match('/<option value="none"\s+selected\b/', $response->getContent()))->toBe(1);
})->group('legacy-blade');

test('store derives the campaign channel from its selected template', function () {
    $smsTemplate = TempleNotificationTemplate::create([
        'name' => 'SMS Template',
        'channel' => 'sms',
        'sms_content' => 'Nội dung SMS',
        'is_active' => true,
    ]);

    $response = $this->post(route('admin.temple-notification-campaign.store'), [
        'notification_category_id' => $this->category->id,
        'template_id' => $smsTemplate->id,
        'title' => 'Chiến dịch SMS',
        'description' => '<p>Nội dung chiến dịch SMS.</p>',
        'target_type' => 'all_subscribers',
        'schedule_type' => 'immediate',
        'status' => 'draft',
    ]);

    $campaign = TempleNotificationCampaign::where('title', 'Chiến dịch SMS')->firstOrFail();

    $response->assertRedirect(route('admin.temple-notification-campaign.detail', $campaign->id));
    expect($campaign->channel)->toBe('sms');
});

test('store action creates a new campaign and records activity log', function () {
    $payload = [
        'notification_category_id' => $this->category->id,
        'template_id' => $this->template->id,
        'title' => 'Chiến Dịch Phật Đản 2026',
        'slug' => 'custom-phat-dan-2026',
        'description' => 'Mô tả chiến dịch Phật Đản',
        'channel' => 'email',
        'target_type' => 'all_subscribers',
        'schedule_type' => 'immediate',
        'status' => 'draft',
    ];

    $response = $this->post(route('admin.temple-notification-campaign.store'), $payload);

    $campaign = TempleNotificationCampaign::where('title', 'Chiến Dịch Phật Đản 2026')->first();

    expect($campaign)->not->toBeNull();
    expect($campaign->slug)->toBe('custom-phat-dan-2026');
    expect($campaign->version)->toBe(1);

    $response->assertRedirect(route('admin.temple-notification-campaign.detail', $campaign->id));

    // Verify activity log recorded
    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', TempleNotificationCampaign::class)
        ->where('record_id', $campaign->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('store requires campaign description and limits sanitized content to three images', function () {
    $payload = [
        'notification_category_id' => $this->category->id,
        'template_id' => $this->template->id,
        'title' => 'Chiến dịch có nội dung',
        'target_type' => 'all_subscribers',
        'schedule_type' => 'immediate',
        'status' => 'draft',
    ];

    $this->post(route('admin.temple-notification-campaign.store'), $payload)
        ->assertSessionHasErrors(['description']);

    $this->post(route('admin.temple-notification-campaign.store'), [
        ...$payload,
        'description' => '<p>&nbsp;</p>',
    ])->assertSessionHasErrors(['description']);

    $this->post(route('admin.temple-notification-campaign.store'), [
        ...$payload,
        'description' => '<p>Nội dung chiến dịch.</p>'.str_repeat('<img src="https://example.test/image.jpg">', 4),
    ])->assertSessionHasErrors(['description']);

    $response = $this->post(route('admin.temple-notification-campaign.store'), [
        ...$payload,
        'description' => '<p>Nội dung chiến dịch.</p><img src="https://example.test/image.jpg" onerror="alert(1)"><img src="https://example.test/image-2.jpg"><img src="https://example.test/image-3.jpg"><script>alert(1)</script>',
    ]);

    $campaign = TempleNotificationCampaign::where('title', 'Chiến dịch có nội dung')->firstOrFail();

    $response->assertRedirect(route('admin.temple-notification-campaign.detail', $campaign->id));
    expect(substr_count($campaign->description, '<img'))->toBe(3)
        ->and($campaign->description)->not->toContain('onerror')
        ->and($campaign->description)->not->toContain('<script');

    $this->get(route('admin.temple-notification-campaign.detail', $campaign->id))
        ->assertOk()
        ->assertSee('Nội dung chiến dịch.')
        ->assertDontSee('onerror')
        ->assertDontSee('<script');
})->group('legacy-blade');

test('campaign details are read-only and show reference data with a back button', function () {
    $campaign = TempleNotificationCampaign::create([
        'notification_category_id' => $this->category->id,
        'template_id' => $this->template->id,
        'title' => 'Chiến dịch Khóa Tu Mùa Hè',
        'channel' => 'sms',
        'target_type' => 'all_event_subscribers',
        'schedule_type' => 'immediate',
        'status' => 'draft',
    ]);

    $detailUrl = route('admin.temple-notification-campaign.detail', $campaign->id);
    $response = $this->get($detailUrl);

    $response->assertOk()
        ->assertSee('Chiến dịch Khóa Tu Mùa Hè')
        ->assertSee('Tin Tức Phật Sự')
        ->assertSee('Template Test')
        ->assertSee('Quay lại')
        ->assertDontSee('name="title"', false)
        ->assertDontSee('Lưu chiến dịch')
        ->assertDontSee('Xác nhận xóa');

    $this->put($detailUrl, ['title' => 'Không được phép sửa'])
        ->assertMethodNotAllowed();
    $this->delete($detailUrl)
        ->assertMethodNotAllowed();
    $this->get($detailUrl.'/delete')
        ->assertNotFound();

    expect($campaign->fresh()->title)->toBe('Chiến dịch Khóa Tu Mùa Hè');
})->group('legacy-blade');

test('store requires a template and schedule data when scheduled', function () {
    $response = $this->post(route('admin.temple-notification-campaign.store'), [
        'notification_category_id' => $this->category->id,
        'title' => 'Chiến dịch thiếu cấu hình',
        'description' => '<p>Nội dung chiến dịch.</p>',
        'channel' => 'email',
        'target_type' => 'all_subscribers',
        'schedule_type' => 'scheduled',
        'status' => 'scheduled',
    ]);

    $response->assertSessionHasErrors(['template_id', 'scheduled_at']);
});

test('scheduled campaigns require a send time at least three hours in the future', function () {
    $payload = [
        'notification_category_id' => $this->category->id,
        'template_id' => $this->template->id,
        'title' => 'Chiến dịch đặt lịch đúng hạn',
        'description' => '<p>Nội dung chiến dịch.</p>',
        'channel' => 'email',
        'target_type' => 'all_subscribers',
        'schedule_type' => 'scheduled',
        'status' => 'scheduled',
    ];

    $this->post(route('admin.temple-notification-campaign.store'), [
        ...$payload,
        'scheduled_at' => now()->addHours(2)->toDateTimeString(),
    ])->assertSessionHasErrors(['scheduled_at']);

    $scheduledAt = now()->addHours(3)->addMinute()->startOfMinute();
    $this->post(route('admin.temple-notification-campaign.store'), [
        ...$payload,
        'title' => 'Chiến dịch đặt lịch hợp lệ',
        'scheduled_at' => $scheduledAt->toDateTimeString(),
    ])->assertRedirect();

    $campaign = TempleNotificationCampaign::where('title', 'Chiến dịch đặt lịch hợp lệ')->first();
    expect($campaign?->scheduled_at?->equalTo($scheduledAt))->toBeTrue();
});

test('recurring campaigns normalize comma-separated month days and reject duplicates', function () {
    $payload = [
        'notification_category_id' => $this->category->id,
        'template_id' => $this->template->id,
        'title' => 'Chiến dịch định kỳ tháng',
        'description' => '<p>Nội dung chiến dịch.</p>',
        'channel' => 'email',
        'target_type' => 'all_subscribers',
        'schedule_type' => 'recurring',
        'status' => 'scheduled',
    ];

    $this->post(route('admin.temple-notification-campaign.store'), [
        ...$payload,
        'recurrence_pattern' => '1, 15, 31',
    ])->assertRedirect();

    expect(TempleNotificationCampaign::where('title', 'Chiến dịch định kỳ tháng')->value('recurrence_pattern'))
        ->toBe('1,15,31');

    $this->post(route('admin.temple-notification-campaign.store'), [
        ...$payload,
        'title' => 'Chiến dịch có ngày lặp',
        'recurrence_pattern' => '1,15,15',
    ])->assertSessionHasErrors(['recurrence_pattern']);
});

test('segment targeting requires supported filters and clears filters for other audiences', function () {
    $payload = [
        'notification_category_id' => $this->category->id,
        'template_id' => $this->template->id,
        'title' => 'Chiến dịch phân đoạn',
        'description' => '<p>Nội dung chiến dịch.</p>',
        'channel' => 'email',
        'target_type' => 'segment',
        'schedule_type' => 'immediate',
        'scheduled_at' => now()->addDays(1)->toDateTimeString(),
        'recurrence_pattern' => '1,15',
        'segment_filter' => ['frequency' => 'monthly'],
        'status' => 'draft',
    ];

    $this->post(route('admin.temple-notification-campaign.store'), $payload)->assertRedirect();
    expect(TempleNotificationCampaign::where('title', 'Chiến dịch phân đoạn')->value('segment_filter'))
        ->toBe(['frequency' => 'monthly']);

    $this->post(route('admin.temple-notification-campaign.store'), [
        ...$payload,
        'title' => 'Chiến dịch thiếu tiêu chí',
        'segment_filter' => ['frequency' => ''],
    ])->assertSessionHasErrors(['segment_filter']);

    $this->post(route('admin.temple-notification-campaign.store'), [
        ...$payload,
        'title' => 'Chiến dịch toàn bộ nhận tin',
        'target_type' => 'all_subscribers',
        'segment_filter' => ['frequency' => 'monthly'],
    ])->assertRedirect();

    expect(TempleNotificationCampaign::where('title', 'Chiến dịch toàn bộ nhận tin')->value('segment_filter'))
        ->toBeNull();

    $campaign = TempleNotificationCampaign::where('title', 'Chiến dịch toàn bộ nhận tin')->first();
    expect($campaign?->scheduled_at)->toBeNull()
        ->and($campaign?->recurrence_pattern)->toBeNull();
});

test('dispatch sends only to subscribed recipients in the selected audience', function () {
    $eventSubscriber = EmailSubscriber::create([
        'email' => 'event@example.com',
        'name' => 'Event Subscriber',
        'subscription_type' => 'events',
        'frequency' => 'weekly',
        'status' => 'subscribed',
        'subscribed_at' => now(),
    ]);

    EmailSubscriber::create([
        'email' => 'news@example.com',
        'name' => 'News Subscriber',
        'subscription_type' => 'all',
        'frequency' => 'weekly',
        'status' => 'subscribed',
        'subscribed_at' => now(),
    ]);

    EmailSubscriber::create([
        'email' => 'unsubscribed@example.com',
        'name' => 'Unsubscribed Event Subscriber',
        'subscription_type' => 'events',
        'frequency' => 'weekly',
        'status' => 'unsubscribed',
        'unsubscribed_at' => now(),
        'subscribed_at' => now()->subDay(),
    ]);

    $campaign = TempleNotificationCampaign::create([
        'notification_category_id' => $this->category->id,
        'template_id' => $this->template->id,
        'title' => 'Chiến dịch nhóm sự kiện',
        'channel' => 'email',
        'target_type' => 'all_event_subscribers',
        'schedule_type' => 'immediate',
        'status' => 'draft',
    ]);

    $logsCreated = app(TempleNotificationCampaignService::class)
        ->dispatchCampaignByCode($campaign->id);

    expect($logsCreated)->toBe(1)
        ->and(TempleNotificationLog::where('campaign_id', $campaign->id)->value('subscriber_id'))
        ->toBe($eventSubscriber->id);
});

test('campaigns targeting no one do not create notification logs', function () {
    EmailSubscriber::create([
        'email' => 'recipient@example.com',
        'name' => 'Subscribed Recipient',
        'subscription_type' => 'all',
        'frequency' => 'weekly',
        'status' => 'subscribed',
        'subscribed_at' => now(),
    ]);

    $response = $this->post(route('admin.temple-notification-campaign.store'), [
        'notification_category_id' => $this->category->id,
        'template_id' => $this->template->id,
        'title' => 'Chiến dịch không gửi',
        'description' => '<p>Nội dung chiến dịch.</p>',
        'target_type' => 'none',
        'schedule_type' => 'immediate',
        'status' => 'draft',
    ]);

    $campaign = TempleNotificationCampaign::where('title', 'Chiến dịch không gửi')->firstOrFail();

    $response->assertRedirect(route('admin.temple-notification-campaign.detail', $campaign->id));
    expect(app(TempleNotificationCampaignService::class)->dispatchCampaignByCode($campaign->id))->toBe(0)
        ->and(TempleNotificationLog::where('campaign_id', $campaign->id)->count())->toBe(0)
        ->and($campaign->fresh()->status)->toBe('completed');
});

test('immediate campaigns dispatch once after being activated', function () {
    EmailSubscriber::create([
        'email' => 'immediate@example.com',
        'name' => 'Immediate Subscriber',
        'subscription_type' => 'all',
        'frequency' => 'daily',
        'status' => 'subscribed',
        'subscribed_at' => now(),
    ]);

    $campaign = TempleNotificationCampaign::create([
        'notification_category_id' => $this->category->id,
        'template_id' => $this->template->id,
        'title' => 'Chiến dịch gửi ngay',
        'channel' => 'email',
        'target_type' => 'all_subscribers',
        'schedule_type' => 'immediate',
        'status' => 'draft',
    ]);
    $campaignService = app(TempleNotificationCampaignService::class);

    expect($campaignService->dispatchDueCampaigns()['processed'])->toBe(0);

    $campaign->update(['status' => 'scheduled']);
    expect($campaignService->dispatchDueCampaigns())->toBe([
        'processed' => 1,
        'logs_created' => 1,
    ]);
    expect($campaignService->dispatchDueCampaigns()['processed'])->toBe(0)
        ->and(TempleNotificationLog::where('campaign_id', $campaign->id)->count())->toBe(1);
});

test('buddhist, admin, and segment audiences resolve only matching subscribers', function () {
    $buddhist = Buddhist::create([
        'full_name' => 'Buddhist Recipient',
    ]);
    $buddhistSubscriber = EmailSubscriber::create([
        'email' => 'buddhist@example.com',
        'name' => 'Buddhist Subscriber',
        'buddhist_id' => $buddhist->id,
        'subscription_type' => 'all',
        'frequency' => 'monthly',
        'status' => 'subscribed',
        'subscribed_at' => now(),
    ]);
    EmailSubscriber::create([
        'email' => 'non-buddhist@example.com',
        'name' => 'Non Buddhist Subscriber',
        'subscription_type' => 'all',
        'frequency' => 'monthly',
        'status' => 'subscribed',
        'subscribed_at' => now(),
    ]);

    $campaign = TempleNotificationCampaign::create([
        'notification_category_id' => $this->category->id,
        'template_id' => $this->template->id,
        'title' => 'Chiến dịch Phật tử',
        'channel' => 'email',
        'target_type' => 'all_buddhists',
        'schedule_type' => 'immediate',
        'status' => 'draft',
    ]);
    $campaignService = app(TempleNotificationCampaignService::class);
    expect($campaignService->dispatchCampaignByCode($campaign->id))->toBe(1)
        ->and(TempleNotificationLog::where('campaign_id', $campaign->id)->value('subscriber_id'))
        ->toBe($buddhistSubscriber->id);

    $adminRecipient = User::factory()->create(['email' => 'campaign-admin@example.com']);
    $adminRole = Role::create([
        'role_name' => 'admin',
        'is_active' => true,
    ]);
    DB::table('role_user')->insert([
        'user_id' => $adminRecipient->id,
        'role_id' => $adminRole->id,
        'assigned_at' => now(),
        'is_active' => true,
    ]);
    $adminSubscriber = EmailSubscriber::create([
        'email' => $adminRecipient->email,
        'name' => 'Admin Subscriber',
        'user_id' => $adminRecipient->id,
        'subscription_type' => 'all',
        'frequency' => 'monthly',
        'status' => 'subscribed',
        'subscribed_at' => now(),
    ]);

    $adminCampaign = TempleNotificationCampaign::create([
        'notification_category_id' => $this->category->id,
        'template_id' => $this->template->id,
        'title' => 'Chiến dịch quản trị viên',
        'channel' => 'email',
        'target_type' => 'all_admins',
        'schedule_type' => 'immediate',
        'status' => 'draft',
    ]);
    expect($campaignService->dispatchCampaignByCode($adminCampaign->id))->toBe(1)
        ->and(TempleNotificationLog::where('campaign_id', $adminCampaign->id)->value('subscriber_id'))
        ->toBe($adminSubscriber->id);

    EmailSubscriber::create([
        'email' => 'weekly@example.com',
        'name' => 'Weekly Subscriber',
        'subscription_type' => 'all',
        'frequency' => 'weekly',
        'status' => 'subscribed',
        'subscribed_at' => now(),
    ]);
    $segmentSubscriber = EmailSubscriber::create([
        'email' => 'monthly@example.com',
        'name' => 'Monthly Subscriber',
        'subscription_type' => 'all',
        'frequency' => 'daily',
        'status' => 'subscribed',
        'subscribed_at' => now(),
    ]);
    $segmentCampaign = TempleNotificationCampaign::create([
        'notification_category_id' => $this->category->id,
        'template_id' => $this->template->id,
        'title' => 'Chiến dịch phân đoạn',
        'channel' => 'email',
        'target_type' => 'segment',
        'segment_filter' => ['frequency' => 'daily'],
        'schedule_type' => 'immediate',
        'status' => 'draft',
    ]);

    expect($campaignService->dispatchCampaignByCode($segmentCampaign->id))->toBe(1)
        ->and(TempleNotificationLog::where('campaign_id', $segmentCampaign->id)->pluck('subscriber_id')->all())
        ->toContain($segmentSubscriber->id);
});

test('store rejects a soft-deleted template', function () {
    $templateId = $this->template->id;
    $this->template->delete();

    $this->get(route('admin.temple-notification-campaign.create'))
        ->assertDontSee('Template Test');

    $response = $this->post(route('admin.temple-notification-campaign.store'), [
        'notification_category_id' => $this->category->id,
        'template_id' => $templateId,
        'title' => 'Chiến dịch mẫu đã xóa',
        'description' => '<p>Nội dung chiến dịch.</p>',
        'channel' => 'email',
        'target_type' => 'all_subscribers',
        'schedule_type' => 'immediate',
        'status' => 'draft',
    ]);

    $response->assertSessionHasErrors(['template_id']);
})->group('legacy-blade');

test('store rejects inactive templates', function () {
    $this->template->update(['is_active' => false]);

    $storeResponse = $this->post(route('admin.temple-notification-campaign.store'), [
        'notification_category_id' => $this->category->id,
        'template_id' => $this->template->id,
        'title' => 'Chiến dịch dùng mẫu tạm ngưng',
        'description' => '<p>Nội dung chiến dịch.</p>',
        'channel' => 'email',
        'target_type' => 'all_subscribers',
        'schedule_type' => 'immediate',
        'status' => 'draft',
    ]);
    $storeResponse->assertSessionHasErrors(['template_id']);
});

test('index returns a structured JSON datatable response', function () {
    TempleNotificationCampaign::create([
        'notification_category_id' => $this->category->id,
        'template_id' => $this->template->id,
        'title' => 'Chiến dịch JSON',
        'channel' => 'email',
        'target_type' => 'all_subscribers',
        'schedule_type' => 'immediate',
        'status' => 'draft',
    ]);

    $response = $this->getJson(route('admin.temple-notification-campaign.index', [
        'search' => 'Chiến dịch JSON',
        'per_page' => 20,
    ]));

    $response->assertOk()
        ->assertJsonStructure([
            'success',
            'data' => [
                '*' => [
                    'id',
                    'id',
                    'title',
                    'notification_category_id',
                    'template_id',
                    'category_name',
                    'template_title',
                    'status_label',
                    'status_badge',
                    'created_at_formatted',
                    'detail_url',
                ],
            ],
            'meta' => ['current_page', 'per_page', 'total', 'last_page', 'from', 'to'],
            'recordsTotal',
            'recordsFiltered',
        ]);

    expect($response->json('success'))->toBeTrue()
        ->and($response->json('meta.total'))->toBe(1)
        ->and($response->json('data.0.template_title'))->toBe('Template Test');
});

test('inertia index, create, detail, update, confirmDelete, and destroy work end to end', function () {
    $campaign = TempleNotificationCampaign::create([
        'notification_category_id' => $this->category->id,
        'template_id' => $this->template->id,
        'title' => 'Chiến dịch Inertia 2026',
        'description' => '<p>Mô tả chiến dịch ban đầu.</p>',
        'channel' => 'email',
        'target_type' => 'all_subscribers',
        'schedule_type' => 'immediate',
        'status' => 'draft',
        'version' => 1,
    ]);

    $this->get(route('admin.temple-notification-campaign.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/temple-notification-campaign/index')
            ->has('campaigns.data', 1)
            ->where('totalCampaigns', 1)
            ->where('totalDraft', 1)
            ->has('categories', 1)
            ->has('statuses', 5)
        );

    $this->get(route('admin.temple-notification-campaign.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/temple-notification-campaign/create')
            ->has('categories', 1)
            ->has('templates', 1)
            ->has('channels', 6)
            ->has('targetTypes', 6)
            ->has('scheduleTypes', 3)
        );

    $this->get(route('admin.temple-notification-campaign.detail', $campaign->id))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/temple-notification-campaign/show')
            ->where('item.id', $campaign->id)
            ->where('item.title', 'Chiến dịch Inertia 2026')
        );

    $this->put(route('admin.temple-notification-campaign.update', $campaign->id), [
        'notification_category_id' => $this->category->id,
        'template_id' => $this->template->id,
        'title' => 'Chiến dịch Inertia Đã Cập Nhật',
        'description' => '<p>Mô tả đã cập nhật.</p>',
        'target_type' => 'all_buddhists',
        'schedule_type' => 'immediate',
        'status' => 'draft',
        'version' => 1,
    ])->assertRedirect(route('admin.temple-notification-campaign.detail', $campaign->id));

    expect($campaign->fresh()->title)->toBe('Chiến dịch Inertia Đã Cập Nhật')
        ->and($campaign->fresh()->version)->toBe(2);

    $this->get(route('admin.temple-notification-campaign.confirmDelete', $campaign->id))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/temple-notification-campaign/delete')
            ->where('item.id', $campaign->id)
        );

    $this->delete(route('admin.temple-notification-campaign.delete', $campaign->id))
        ->assertRedirect(route('admin.temple-notification-campaign.index'));

    expect(TempleNotificationCampaign::find($campaign->id))->toBeNull()
        ->and(TempleNotificationCampaign::withTrashed()->find($campaign->id))->not->toBeNull();
});
