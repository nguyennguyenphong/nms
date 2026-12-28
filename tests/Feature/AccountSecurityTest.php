<?php

declare(strict_types=1);

use App\Models\Role;
use App\Models\User;
use App\Models\UserSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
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
    ])->assertSessionHasNoErrors()
        ->assertSessionHas('type', 'success')
        ->assertSessionHas('message', trans('admin.accountSettings.updatedSuccess'))
        ->assertRedirect();

    $this->user->refresh();
    expect($this->user->username)->toBe('updated_admin')
        ->and($this->user->email)->toBe('updated_admin@example.com')
        ->and($this->user->phone)->toBe('0901234567');

    $this->put(route('admin.account.settings.update'), [
        'username' => 'updated_admin',
        'email' => 'updated_admin@example.com',
        'phone' => '0901234567',
    ])->assertSessionHasNoErrors()
        ->assertSessionHas('type', 'info')
        ->assertSessionHas('message', trans('admin.messages.noChanges'))
        ->assertRedirect();
});

test('admin can upload and remove account avatar via shared media pipeline', function () {
    Storage::fake('public');

    $avatarFile = UploadedFile::fake()->image('admin-avatar.png', 200, 200);

    $this->put(route('admin.account.settings.update'), [
        'username' => $this->user->username,
        'email' => $this->user->email,
        'phone' => $this->user->phone,
        'user_avatar' => $avatarFile,
    ])->assertSessionHasNoErrors()
        ->assertSessionHas('type', 'success')
        ->assertRedirect();

    $this->user->refresh();
    expect($this->user->user_avatar)->not->toBeNull()
        ->and($this->user->user_avatar)->toStartWith('storage/');

    $relativePath = str_replace('storage/', '', (string) $this->user->user_avatar);
    Storage::disk('public')->assertExists($relativePath);

    $this->get(route('admin.account.settings'))
        ->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page
            ->where('admin.user.user_avatar', $this->user->user_avatar)
            ->where('account.user_avatar', $this->user->user_avatar)
        );

    $this->put(route('admin.account.settings.update'), [
        'username' => $this->user->username,
        'email' => $this->user->email,
        'phone' => $this->user->phone,
        'remove_avatar' => true,
    ])->assertSessionHasNoErrors()
        ->assertSessionHas('type', 'success')
        ->assertRedirect();

    $this->user->refresh();
    expect($this->user->user_avatar)->toBeNull();
    Storage::disk('public')->assertMissing($relativePath);
});

test('admin password update enforces 8 to 20 chars with letters, mixed case, numbers, and symbols', function () {
    $this->withoutMiddleware(ThrottleRequests::class);

    foreach (['NewPass123', 'newpass123!', 'NEWPASS123!', 'NewPass!@#', 'Np1!', 'NewPass123!TooLongPassword'] as $invalidPassword) {
        $this->put(route('admin.account.security.password'), [
            'current_password' => 'OldPass123!',
            'password' => $invalidPassword,
            'password_confirmation' => $invalidPassword,
        ])->assertSessionHasErrors('password');
    }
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
    ])->assertSessionHasNoErrors()
        ->assertSessionHas('type', 'success')
        ->assertSessionHas('message', trans('admin.accountSecurity.passwordUpdated'))
        ->assertRedirect();

    $this->user->refresh();
    expect(Hash::check('NewPass123!', $this->user->password))->toBeTrue();
});

test('admin can toggle own two-factor authentication with password confirmation', function () {
    $this->put(route('admin.account.security.two-factor'), [
        'two_factor_enabled' => true,
        'current_password' => 'OldPass123!',
    ])->assertSessionHasNoErrors()
        ->assertSessionHas('type', 'success')
        ->assertSessionHas('message', trans('admin.accountSecurity.twoFactorEnabledMsg'))
        ->assertRedirect();

    $this->user->refresh();
    expect($this->user->two_factor_enabled)->toBeTrue();

    $this->put(route('admin.account.security.two-factor'), [
        'two_factor_enabled' => true,
        'current_password' => 'OldPass123!',
    ])->assertSessionHasNoErrors()
        ->assertSessionHas('type', 'info')
        ->assertSessionHas('message', trans('admin.messages.noChanges'))
        ->assertRedirect();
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

test('admin can revoke all other active sessions at once', function () {
    $sessionOne = UserSession::query()->create([
        'id' => 'other-device-one',
        'user_id' => $this->user->id,
        'ip_address' => '127.0.0.1',
        'user_agent' => 'DeviceOne/1.0',
        'payload' => '',
        'last_activity' => time(),
    ]);

    $sessionTwo = UserSession::query()->create([
        'id' => 'other-device-two',
        'user_id' => $this->user->id,
        'ip_address' => '127.0.0.2',
        'user_agent' => 'DeviceTwo/1.0',
        'payload' => '',
        'last_activity' => time(),
    ]);

    $otherUser = User::factory()->create();
    $otherSession = UserSession::query()->create([
        'id' => 'foreign-device',
        'user_id' => $otherUser->id,
        'ip_address' => '10.0.0.9',
        'user_agent' => 'Foreign/1.0',
        'payload' => '',
        'last_activity' => time(),
    ]);

    $this->delete(route('admin.account.security.sessions.revoke-all'))
        ->assertSessionHas('type', 'success')
        ->assertSessionHas('message', trans('admin.accountSecurity.allSessionsRevoked'))
        ->assertRedirect(route('admin.auth.login'));

    $this->assertGuest('admin');

    $sessionOne->refresh();
    $sessionTwo->refresh();
    $otherSession->refresh();

    expect($sessionOne->revoked_at)->not->toBeNull()
        ->and($sessionTwo->revoked_at)->not->toBeNull()
        ->and($otherSession->revoked_at)->toBeNull();
});
