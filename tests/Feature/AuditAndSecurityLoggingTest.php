<?php

use App\Models\ActivityLog;
use App\Models\SecurityLog;
use App\Models\TempleEventCategory;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('activity log automatically captures full enterprise context and field diff without nulls', function () {
    $user = User::factory()->create();
    $this->actingAs($user, 'admin');

    $this->post(route('admin.temple-event-category.store'), [
        'event_category_name' => 'Đại Lễ Phật Đản',
        'description' => 'Mô tả ban đầu',
        'is_active' => true,
        'display_order' => 1,
    ])->assertRedirect();

    $category = TempleEventCategory::query()->firstOrFail();

    $this->put(route('admin.temple-event-category.update', $category->id), [
        'event_category_name' => 'Đại Lễ Phật Đản 2026',
        'description' => 'Mô tả cập nhật',
        'is_active' => true,
        'display_order' => 2,
        'version' => 1,
    ])->assertRedirect();

    $updateLog = ActivityLog::query()
        ->where('table_name', 'temple_event_categories')
        ->where('action', 'update')
        ->latest('id')
        ->first();

    expect($updateLog)->not->toBeNull()
        ->and($updateLog->user_id)->toBe($user->id)
        ->and($updateLog->username_snapshot)->not->toBeEmpty()
        ->and($updateLog->role_code_snapshot)->not->toBeEmpty()
        ->and($updateLog->module)->toBe('TEMPLE_EVENT_CATEGORY')
        ->and($updateLog->severity)->toBe('INFO')
        ->and($updateLog->target_summary)->toContain('TempleEventCategory')
        ->and($updateLog->changed_fields)->toContain('event_category_name', 'display_order')
        ->and($updateLog->diff_data)->toHaveKey('event_category_name')
        ->and($updateLog->ip_address)->not->toBeEmpty()
        ->and($updateLog->client_type)->toBe('WEB')
        ->and($updateLog->device_id)->not->toBeEmpty()
        ->and($updateLog->request_id)->not->toBeEmpty()
        ->and($updateLog->trace_id)->not->toBeEmpty()
        ->and($updateLog->span_id)->not->toBeEmpty()
        ->and($updateLog->method)->toBe('PUT')
        ->and($updateLog->status_code)->toBe(200)
        ->and($updateLog->metadata)->toHaveKey('app_env');
});

test('updating user password redacts secret in activity log and automatically creates security log', function () {
    $user = User::factory()->create([
        'password' => Hash::make('OldPassword@123'),
    ]);

    $this->actingAs($user, 'admin');

    $user->update([
        'password' => Hash::make('NewPassword@456'),
    ]);

    $activity = ActivityLog::query()
        ->where('table_name', 'users')
        ->where('action', 'update')
        ->latest('id')
        ->first();

    expect($activity)->not->toBeNull()
        ->and($activity->new_values['password'] ?? null)->toBe('[REDACTED]')
        ->and($activity->diff_data['password']['new'] ?? null)->toBe('[REDACTED]');

    $security = SecurityLog::query()
        ->where('event_type', 'password_change')
        ->where('user_id', $user->id)
        ->latest('id')
        ->first();

    expect($security)->not->toBeNull()
        ->and($security->action)->toBe('PASSWORD_CHANGE')
        ->and($security->severity)->toBe('WARNING')
        ->and($security->is_security_event)->toBeTrue()
        ->and($security->new_data['password'] ?? null)->toBe('[REDACTED]')
        ->and($security->request_id)->not->toBeEmpty()
        ->and($security->trace_id)->not->toBeEmpty();
});

test('auth events automatically dispatch enterprise security logs', function () {
    $user = User::factory()->create();

    event(new Login('admin', $user, true));
    event(new Failed('admin', $user, ['email' => $user->email, 'password' => 'wrong']));
    event(new PasswordReset($user));
    event(new Logout('admin', $user));

    expect(SecurityLog::query()->where('event_type', 'login')->exists())->toBeTrue()
        ->and(SecurityLog::query()->where('event_type', 'login_failed')->exists())->toBeTrue()
        ->and(SecurityLog::query()->where('event_type', 'password_reset')->exists())->toBeTrue()
        ->and(SecurityLog::query()->where('event_type', 'logout')->exists())->toBeTrue();

    $failed = SecurityLog::query()->where('event_type', 'login_failed')->firstOrFail();
    expect($failed->status)->toBe(SecurityLog::STATUS_FAILED)
        ->and($failed->severity)->toBe('WARNING')
        ->and($failed->target_account)->toBe($user->email)
        ->and($failed->is_security_event)->toBeTrue();
});
