<?php

use App\Modules\Admin\Application\DTOs\TempleNotificationCampaign\TempleNotificationCampaignDTO;
use App\Modules\Admin\Domain\Entities\TempleNotificationCampaign;
use App\Modules\Admin\Domain\Exceptions\BusinessException;

test('TempleNotificationCampaignDTO captures custom slug when provided', function () {
    $dto = TempleNotificationCampaignDTO::forCreate([
        'notification_category_id' => 1,
        'title' => 'Vu Lan Campaign 2026',
        'slug' => 'custom-vulan-slug',
        'channel' => 'email',
        'target_type' => 'all_subscribers',
        'schedule_type' => 'immediate',
        'status' => 'draft',
    ], 1);

    expect($dto->title)->toBe('Vu Lan Campaign 2026');
    expect($dto->slug)->toBe('custom-vulan-slug');
    expect($dto->channel)->toBe('email');
    expect($dto->target_type)->toBe('all_subscribers');
    expect($dto->created_by)->toBe(1);
});

test('TempleNotificationCampaignDTO sets slug to null when empty or omitted', function () {
    $dto = TempleNotificationCampaignDTO::forCreate([
        'notification_category_id' => 1,
        'title' => 'Phật Đản 2026',
        'slug' => '   ',
        'channel' => 'sms',
        'target_type' => 'news_subscribers',
        'schedule_type' => 'scheduled',
        'status' => 'scheduled',
    ], 2);

    expect($dto->slug)->toBeNull();
});

test('TempleNotificationCampaignDTO captures version and fields correctly', function () {
    $dto = TempleNotificationCampaignDTO::forUpdate([
        'notification_category_id' => 2,
        'title' => 'Updated Campaign Title',
        'slug' => 'updated-campaign-slug',
        'channel' => 'push',
        'target_type' => 'event_subscribers',
        'schedule_type' => 'recurring',
        'status' => 'sending',
        'version' => 3,
    ], 'CAMP-2026-0001', 5);

    expect($dto->code)->toBe('CAMP-2026-0001');
    expect($dto->version)->toBe(3);
    expect($dto->updated_by)->toBe(5);
    expect($dto->slug)->toBe('updated-campaign-slug');
});

test('TempleNotificationCampaignDTO captures schedule and audience fields', function () {
    $scheduledAt = '2026-12-01 09:30:00';
    $segmentFilter = ['province' => 'Long Khanh'];

    $dto = TempleNotificationCampaignDTO::forUpdate([
        'notification_category_id' => 2,
        'template_id' => 7,
        'title' => 'Scheduled Campaign',
        'channel' => 'email',
        'target_type' => 'segment',
        'segment_filter' => $segmentFilter,
        'schedule_type' => 'recurring',
        'scheduled_at' => $scheduledAt,
        'recurrence_pattern' => '1,15',
        'status' => 'scheduled',
        'version' => 4,
    ], 'CAMP-2026-0002', 5);

    expect($dto->segment_filter)->toBe($segmentFilter)
        ->and($dto->scheduled_at?->toDateTimeString())->toBe($scheduledAt)
        ->and($dto->recurrence_pattern)->toBe('1,15');
});

test('TempleNotificationCampaign Domain Entity getters and setters work correctly', function () {
    $entity = new TempleNotificationCampaign(
        id: 10,
        code: 'CAMP-TEST-100',
        notification_category_id: 1,
        template_id: null,
        title: 'Domain Entity Test',
        slug: 'domain-entity-test',
        description: 'Test description',
        channel: 'email',
        target_type: 'all_subscribers',
        segment_filter: null,
        recipient_count: 100,
        sent_count: 90,
        delivered_count: 85,
        failed_count: 5,
        opened_count: 50,
        clicked_count: 20,
        schedule_type: 'immediate',
        scheduled_at: null,
        recurrence_pattern: null,
        status: 'completed',
        version: 1,
        sent_at: null,
        deleted_at: null,
        created_at: null,
        updated_at: null,
        created_by: '1',
        updated_by: '1'
    );

    expect($entity->getId())->toBe(10);
    expect($entity->getCode())->toBe('CAMP-TEST-100');
    expect($entity->getTitle())->toBe('Domain Entity Test');
    expect($entity->getVersion())->toBe(1);
    expect($entity->getStatus())->toBe('completed');
});

test('TempleNotificationCampaign Domain Entity throws BusinessException for short title', function () {
    expect(fn () => TempleNotificationCampaign::create(
        code: 'CAMP-TEST-ERR',
        notification_category_id: 1,
        template_id: null,
        title: 'AB', // < 3 characters
        slug: null,
        description: null,
        channel: 'email',
        target_type: 'all_subscribers',
        segment_filter: null,
        schedule_type: 'immediate',
        scheduled_at: null,
        recurrence_pattern: null,
        status: 'draft',
        created_by: '1',
        updated_by: '1'
    ))->toThrow(BusinessException::class, 'Campaign title is too short');
});

test('TempleNotificationCampaign Domain Entity throws BusinessException for invalid category ID', function () {
    expect(fn () => TempleNotificationCampaign::create(
        code: 'CAMP-TEST-ERR',
        notification_category_id: 0, // invalid ID
        template_id: null,
        title: 'Valid Campaign Title',
        slug: null,
        description: null,
        channel: 'email',
        target_type: 'all_subscribers',
        segment_filter: null,
        schedule_type: 'immediate',
        scheduled_at: null,
        recurrence_pattern: null,
        status: 'draft',
        created_by: '1',
        updated_by: '1'
    ))->toThrow(BusinessException::class, 'Invalid notification category selection');
});
