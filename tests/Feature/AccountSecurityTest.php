<?php

declare(strict_types=1);

use App\Models\Role;
use App\Models\User;
use App\Models\UserSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create([
        'is_active' => true,
        'password' => Hash::make('OldPass123!'),
        'two_factor_enabled' => false,
    ]);
    $role = Role::query()->firstOrCreate(
        ['role_name' => 'superadmin'],
        ['is_system' => true, 'is_active' => true],
    );

    $this->user->roles()->attach($role->id, [
        'assigned_at' => now(),
        'is_active' => true,
    ]);
    $this->actingAs($this->user, 'admin');
});

test('admin shared routes include settings, appearance, and security and security page renders', function () {
    $this->get(route('admin.account.security'))
        ->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/account/security')
            ->where('admin.routes.settings', route('admin.account.settings'))
            ->where('admin.routes.appearance', route('admin.setting.index', ['group' => 'appearance']))
            ->where('admin.routes.security', route('admin.account.security'))
            ->where('account.username', $this->user->username)
        );
});

test('admin can view and update own account settings', function () {
    $otherUser = User::factory()->create([
        'username' => 'taken_admin',
        'email' => 'taken@example.com',
    ]);

    $this->get(route('admin.account.settings'))
        ->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/account/settings')
            ->where('account.username', $this->user->username)
            ->where('account.email', $this->user->email)
        );

    $this->put(route('admin.account.settings.update'), [
        'username' => $otherUser->username,
        'email' => $otherUser->email,
    ])->assertSessionHasErrors(['username', 'email']);

    $this->put(route('admin.account.settings.update'), [
        'username' => 'updated_admin',
        'email' => 'updated_admin@example.com',
        'phone' => '0901234567',
    ])->assertSessionHasNoErrors()->assertRedirect();

    $this->user->refresh();
    expect($this->user->username)->toBe('updated_admin')
        ->and($this->user->email)->toBe('updated_admin@example.com')
        ->and($this->user->phone)->toBe('0901234567');
});

test('admin can update own password after verifying current password', function () {
    $this->put(route('admin.account.security.password'), [
        'current_password' => 'WrongPassword1!',
        'password' => 'NewPass123!',
        'password_confirmation' => 'NewPass123!',
    ])->assertSessionHasErrors('current_password');

    $this->put(route('admin.account.security.password'), [
        'current_password' => 'OldPass123!',
        'password' => 'NewPass123!',
        'password_confirmation' => 'NewPass123!',
    ])->assertSessionHasNoErrors()->assertRedirect();

    $this->user->refresh();
    expect(Hash::check('NewPass123!', $this->user->password))->toBeTrue();
});

test('admin can toggle own two-factor authentication with password confirmation', function () {
    $this->put(route('admin.account.security.two-factor'), [
        'two_factor_enabled' => true,
        'current_password' => 'OldPass123!',
    ])->assertSessionHasNoErrors()->assertRedirect();

    $this->user->refresh();
    expect($this->user->two_factor_enabled)->toBeTrue();
});

test('admin can revoke own other session and cannot revoke another users session', function () {
    $ownSession = UserSession::query()->create([
        'id' => 'other-device-session-id',
        'user_id' => $this->user->id,
        'ip_address' => '127.0.0.1',
        'user_agent' => 'TestBrowser/1.0',
        'payload' => '',
        'last_activity' => time(),
    ]);

    $otherUser = User::factory()->create();
    $otherSession = UserSession::query()->create([
        'id' => 'foreign-user-session-id',
        'user_id' => $otherUser->id,
        'ip_address' => '10.0.0.2',
        'user_agent' => 'OtherBrowser/1.0',
        'payload' => '',
        'last_activity' => time(),
    ]);

    $this->delete(route('admin.account.security.sessions.revoke', ['sessionId' => $ownSession->id]))
        ->assertRedirect();

    $ownSession->refresh();
    expect($ownSession->revoked_at)->not->toBeNull();

    $this->delete(route('admin.account.security.sessions.revoke', ['sessionId' => $otherSession->id]))
        ->assertRedirect();

    $otherSession->refresh();
    expect($otherSession->revoked_at)->toBeNull();
});
