<?php

use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\SecurityLog;
use App\Models\TempleEventCategory;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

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

test('activity log UI is strictly read-only, enforces permission, and renders Inertia index and show', function () {
    $superadminRole = Role::firstOrCreate(
        ['role_name' => 'superadmin'],
        ['is_system' => true, 'is_active' => true],
    );
    $admin = User::factory()->create(['is_active' => true]);
    $admin->roles()->attach($superadminRole->id, [
        'assigned_at' => now(),
        'is_active' => true,
    ]);
    $this->actingAs($admin, 'admin');

    $log = ActivityLog::query()->create([
        'user_id' => $admin->id,
        'username_snapshot' => $admin->username,
        'role_code_snapshot' => 'superadmin',
        'module' => 'USERS',
        'action' => 'update',
        'severity' => 'INFO',
        'table_name' => 'users',
        'record_id' => $admin->id,
        'target_summary' => 'User #'.$admin->id,
        'status' => 'success',
        'old_values' => ['phone' => '0900000000'],
        'new_values' => ['phone' => '0911111111'],
        'changed_fields' => ['phone'],
    ]);

    $expectedTotal = ActivityLog::query()->count();

    $this->get(route('admin.activity-log.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/activity-log/index')
            ->where('totalLogs', $expectedTotal)
            ->has('logs.data', $expectedTotal)
            ->missing('logs.data.0.old_values')
        );

    $this->get(route('admin.activity-log.show', ['id' => $log->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/activity-log/show')
            ->where('item.id', $log->id)
            ->where('item.changed_fields', ['phone'])
        );

    expect(\Illuminate\Support\Facades\Route::has('admin.activity-log.store'))->toBeFalse()
        ->and(\Illuminate\Support\Facades\Route::has('admin.activity-log.update'))->toBeFalse()
        ->and(\Illuminate\Support\Facades\Route::has('admin.activity-log.delete'))->toBeFalse();
});

test('security log UI is strictly read-only, enforces permission, and renders Inertia index and show', function () {
    $superadminRole = Role::firstOrCreate(
        ['role_name' => 'superadmin'],
        ['is_system' => true, 'is_active' => true],
    );
    $admin = User::factory()->create(['is_active' => true]);
    $admin->roles()->attach($superadminRole->id, [
        'assigned_at' => now(),
        'is_active' => true,
    ]);
    $this->actingAs($admin, 'admin');

    $log = SecurityLog::query()->create([
        'user_id' => $admin->id,
        'target_account' => $admin->email,
        'username_snapshot' => $admin->username,
        'role_code_snapshot' => 'superadmin',
        'module' => 'AUTH',
        'event_type' => 'login',
        'action' => 'LOGIN',
        'severity' => 'INFO',
        'status' => SecurityLog::STATUS_SUCCESS,
        'ip_address' => '127.0.0.1',
        'location' => 'Vietnam',
        'old_data' => ['attempts' => 1],
        'new_data' => ['attempts' => 0],
        'changed_fields' => ['attempts'],
    ]);

    $expectedTotal = SecurityLog::query()->count();

    $this->get(route('admin.security-log.list'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/security-log/index')
            ->where('totalLogs', $expectedTotal)
            ->has('logs.data', $expectedTotal)
            ->missing('logs.data.0.old_data')
        );

    $this->get(route('admin.security-log.show', ['id' => $log->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/security-log/show')
            ->where('item.id', $log->id)
            ->where('item.status', 'success')
            ->where('item.changed_fields', ['attempts'])
        );

    expect(\Illuminate\Support\Facades\Route::has('admin.security-log.store'))->toBeFalse()
        ->and(\Illuminate\Support\Facades\Route::has('admin.security-log.update'))->toBeFalse()
        ->and(\Illuminate\Support\Facades\Route::has('admin.security-log.delete'))->toBeFalse();
});
