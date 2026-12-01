<?php

use App\Models\TempleNotificationCampaign;
use Carbon\Carbon;
use Tests\TestCase;

uses(TestCase::class);

test('isScheduledDue returns true when scheduled time is past or present', function () {
    $pastCampaign = new TempleNotificationCampaign([
        'schedule_type' => 'scheduled',
        'status' => 'scheduled',
        'scheduled_at' => Carbon::parse('2026-09-09 10:00:00'),
    ]);

    $now = Carbon::parse('2026-09-09 10:05:00');
    expect($pastCampaign->isScheduledDue($now))->toBeTrue();

    $futureCampaign = new TempleNotificationCampaign([
        'schedule_type' => 'scheduled',
        'status' => 'scheduled',
        'scheduled_at' => Carbon::parse('2026-09-09 11:00:00'),
    ]);
    expect($futureCampaign->isScheduledDue($now))->toBeFalse();
});

test('isRecurringDueToday correctly parses comma separated days of month', function () {
    $now = Carbon::parse('2026-09-09 08:00:00'); // 9th day of month

    $matchingCampaign = new TempleNotificationCampaign([
        'schedule_type' => 'recurring',
        'status' => 'scheduled',
        'recurrence_pattern' => '1, 9, 15, 30',
        'sent_at' => null,
    ]);

    expect($matchingCampaign->isRecurringDueToday($now))->toBeTrue();

    $nonMatchingCampaign = new TempleNotificationCampaign([
        'schedule_type' => 'recurring',
        'status' => 'scheduled',
        'recurrence_pattern' => '1, 15, 30',
        'sent_at' => null,
    ]);

    expect($nonMatchingCampaign->isRecurringDueToday($now))->toBeFalse();
});

test('isRecurringDueToday prevents duplicate sending on the same day', function () {
    $now = Carbon::parse('2026-09-09 14:00:00'); // 9th day of month

    $alreadySentToday = new TempleNotificationCampaign([
        'schedule_type' => 'recurring',
        'status' => 'scheduled',
        'recurrence_pattern' => '1, 9, 15',
        'sent_at' => Carbon::parse('2026-09-09 08:00:00'), // sent earlier today
    ]);

    expect($alreadySentToday->isRecurringDueToday($now))->toBeFalse();
});

test('isRecurringDueToday ignores campaigns that are not scheduled', function () {
    $draftCampaign = new TempleNotificationCampaign([
        'schedule_type' => 'recurring',
        'status' => 'draft',
        'recurrence_pattern' => '9,15',
    ]);

    expect($draftCampaign->isRecurringDueToday(Carbon::parse('2026-09-09 08:00:00')))->toBeFalse();
});
