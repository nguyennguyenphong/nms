<?php

use App\Models\Role;
use App\Models\User;
use App\Modules\Admin\Infrastructure\Mail\AdminTwoFactorOtpMail;
use App\Modules\Admin\Infrastructure\Mail\UserPasswordResetByAdminMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create([
        'username' => 'admin_master',
        'email' => 'admin.master@example.test',
    ]);
    $this->actingAs($this->admin, 'admin');

    $this->validPayload = fn (array $overrides = []) => array_merge([
        'username' => 'phattu_user',
        'email' => 'phattu.user@example.test',
        'phone' => '0901234567',
        'password' => 'secret123',
        'is_active' => true,
        'two_factor_enabled' => false,
    ], $overrides);
});

test('user index, create, detail, and delete confirmation render Inertia pages without leaking secrets', function () {
    $target = User::factory()->create([
        'username' => 'member_alpha',
        'email' => 'member.alpha@example.test',
        'two_factor_secret' => 'SUPER_SECRET_TOTP',
        'remember_token' => 'SUPER_SECRET_TOKEN',
    ]);

    $this->get(route('admin.user.list'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/user/index')
            ->where('filters.sortBy', 'updatedAt')
            ->where('filters.sortDir', 'desc')
            ->where('totalUsers', 2)
            ->missing('users.data.0.password')
            ->missing('users.data.0.two_factor_secret')
            ->missing('users.data.0.remember_token')
        );

    $this->get(route('admin.user.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/user/create')
            ->where('urls.store', route('admin.user.store'))
        );

    $this->get(route('admin.user.show', ['id' => $target->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/user/show')
            ->where('item.id', $target->id)
            ->where('item.username', 'member_alpha')
            ->missing('item.password')
            ->missing('item.two_factor_secret')
            ->missing('item.remember_token')
        );

    $this->get(route('admin.user.confirmDelete', ['id' => $target->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/user/delete')
            ->where('item.id', $target->id)
        );
});

test('store creates user with media uploads, enforces unique username/email, and redirects to show', function () {
    Storage::fake('public');

    $response = $this->post(route('admin.user.store'), ($this->validPayload)([
        'email' => '  PhatTu.User@Example.Test ',
        'user_avatar' => UploadedFile::fake()->image('avatar.png', 100, 100),
        'image_qr' => UploadedFile::fake()->image('qr.png', 100, 100),
    ]));

    $created = User::query()->where('username', 'phattu_user')->firstOrFail();

    $response->assertRedirect(route('admin.user.show', ['id' => $created->id]))
        ->assertSessionHas('type', 'success');

    expect($created->email)->toBe('phattu.user@example.test')
        ->and($created->created_by)->toBe($this->admin->id)
        ->and($created->user_avatar)->not->toBeNull()
        ->and($created->image_qr)->not->toBeNull()
        ->and(Hash::check('secret123', $created->password))->toBeTrue();

    // Duplicate username/email rejected
    $this->post(route('admin.user.store'), ($this->validPayload)())
        ->assertSessionHasErrors(['username', 'email']);
});

test('search filters case-insensitively without matching record ID', function () {
    $target = User::factory()->create([
        'username' => 'unique_search_user',
        'email' => 'unique.search@example.test',
        'phone' => '0987654399',
    ]);

    $this->get(route('admin.user.list', ['search' => (string) $target->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('users.data', 0)
        );

    $this->get(route('admin.user.list', ['search' => 'UNIQUE_SEARCH']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('users.data', 1)
            ->where('users.data.0.id', $target->id)
        );
});

test('update handles unchanged payload, optional password update, lock/unlock, self-protection, and delete', function () {
    Storage::fake('public');

    $this->post(route('admin.user.store'), ($this->validPayload)())->assertRedirect();
    $target = User::query()->where('username', 'phattu_user')->firstOrFail();
    $originalPasswordHash = $target->password;

    // Personal QR PNG is automatically generated on create when not uploaded
    expect($target->image_qr)->toEndWith('.png');
    Storage::disk('public')->assertExists($target->image_qr);

    // Unchanged payload (without password) -> info flash
    $this->put(route('admin.user.update', ['id' => $target->id]), ($this->validPayload)([
        'password' => '',
    ]))
        ->assertRedirect(route('admin.user.show', ['id' => $target->id]))
        ->assertSessionHas('type', 'info');

    $target->refresh();
    expect($target->password)->toBe($originalPasswordHash);

    // Update password and 2FA
    $this->put(route('admin.user.update', ['id' => $target->id]), ($this->validPayload)([
        'password' => 'newpass123',
        'two_factor_enabled' => true,
    ]))
        ->assertRedirect(route('admin.user.show', ['id' => $target->id]))
        ->assertSessionHas('type', 'success');

    $target->refresh();
    expect($target->two_factor_enabled)->toBeTrue()
        ->and(Hash::check('newpass123', $target->password))->toBeTrue();

    // Prevent locking or deleting self
    $this->post(route('admin.user.lock', ['id' => $this->admin->id]), ['is_active' => false])
        ->assertSessionHas('type', 'error');
    $this->delete(route('admin.user.delete', ['id' => $this->admin->id]))
        ->assertSessionHas('type', 'error');

    // Lock target user
    $this->post(route('admin.user.lock', ['id' => $target->id]), [
        'is_active' => false,
        'locked_until' => now()->addDay()->toDateTimeString(),
    ])->assertSessionHas('type', 'success');

    $target->refresh();
    expect($target->is_active)->toBeFalse()
        ->and($target->locked_until)->not->toBeNull();

    // Soft delete target user
    $this->delete(route('admin.user.delete', ['id' => $target->id]))
        ->assertRedirect(route('admin.user.list'))
        ->assertSessionHas('type', 'success');

    $this->assertSoftDeleted('users', ['id' => $target->id]);
});

test('admin can reset another user password and email it, but cannot reset own password', function () {
    Mail::fake();

    $target = User::factory()->create([
        'username' => 'reset_target',
        'email' => 'reset.target@example.test',
        'password' => Hash::make('OldPassword123!'),
        'remember_token' => 'old-remember-token',
        'locked_until' => now()->addHours(2),
        'login_attempts' => 4,
    ]);

    // Cannot reset own password
    $this->post(route('admin.user.resetPassword', ['id' => $this->admin->id]))
        ->assertSessionHas('type', 'error');

    Mail::assertNothingSent();

    // Reset target user's password
    $this->post(route('admin.user.resetPassword', ['id' => $target->id]))
        ->assertSessionHas('type', 'success');

    $target->refresh();
    expect(Hash::check('OldPassword123!', $target->password))->toBeFalse()
        ->and($target->remember_token)->toBeNull()
        ->and($target->locked_until)->toBeNull()
        ->and($target->login_attempts)->toBe(0);

    Mail::assertSent(UserPasswordResetByAdminMail::class, function (UserPasswordResetByAdminMail $mail) use ($target) {
        return $mail->hasTo($target->email)
            && strlen($mail->plainPassword) === 12
            && Hash::check($mail->plainPassword, $target->password);
    });
});

test('admin login enforces 2FA email OTP challenge when two_factor_enabled is true', function () {
    Mail::fake();
    auth('admin')->logout();

    $adminRole = Role::firstOrCreate(['role_name' => 'admin']);

    $user = User::factory()->create([
        'username' => 'twofa_admin',
        'email' => 'twofa.admin@example.test',
        'password' => Hash::make('SecretPass123!'),
        'is_active' => true,
        'two_factor_enabled' => true,
        'two_factor_secret' => 'ABCDEFGHIJKLMNOP',
    ]);
    $user->roles()->attach($adminRole->id, ['assigned_at' => now()]);

    $this->post(route('admin.auth.login.post'), [
        'email' => $user->email,
        'password' => 'SecretPass123!',
    ])->assertRedirect(route('admin.auth.twoFactorChallenge'));

    expect(auth('admin')->check())->toBeFalse();

    $capturedOtp = null;
    Mail::assertSent(AdminTwoFactorOtpMail::class, function (AdminTwoFactorOtpMail $mail) use ($user, &$capturedOtp) {
        $capturedOtp = $mail->otp;

        return $mail->hasTo($user->email) && strlen($mail->otp) === 6;
    });

    expect($capturedOtp)->not->toBeNull();

    // Invalid OTP stays on challenge page
    $this->post(route('admin.auth.twoFactorChallenge.post'), [
        'otp' => '000000',
    ])->assertSessionHasErrors('otp');

    expect(auth('admin')->check())->toBeFalse();

    // Valid OTP completes admin login
    $this->post(route('admin.auth.twoFactorChallenge.post'), [
        'otp' => $capturedOtp,
    ])->assertRedirect(route('admin.dashboard.index'));

    expect(auth('admin')->check())->toBeTrue()
        ->and(auth('admin')->id())->toBe($user->id);
});

test('locked account blocks login until unlocked via admin lock endpoint', function () {
    $adminRole = Role::firstOrCreate(['role_name' => 'admin']);

    $target = User::factory()->create([
        'username' => 'lockable_admin',
        'email' => 'lockable.admin@example.test',
        'password' => Hash::make('SecretPass123!'),
        'is_active' => true,
        'locked_until' => now()->addMinutes(30),
        'login_attempts' => 5,
    ]);
    $target->roles()->attach($adminRole->id, ['assigned_at' => now()]);

    // Verify locked account cannot log in
    auth('admin')->logout();
    $this->post(route('admin.auth.login.post'), [
        'email' => $target->email,
        'password' => 'SecretPass123!',
    ])->assertSessionHasErrors('email');
    expect(auth('admin')->check())->toBeFalse();

    // Admin unlocks the account
    $this->actingAs($this->admin, 'admin');
    $this->post(route('admin.user.lock', ['id' => $target->id]), [
        'is_active' => true,
        'locked_until' => null,
    ])->assertSessionHas('type', 'success');

    $target->refresh();
    expect($target->is_active)->toBeTrue()
        ->and($target->locked_until)->toBeNull()
        ->and($target->login_attempts)->toBe(0);

    // Unlocked account can now log in
    auth('admin')->logout();
    $this->post(route('admin.auth.login.post'), [
        'email' => $target->email,
        'password' => 'SecretPass123!',
    ])->assertRedirect(route('admin.dashboard.index'));

    expect(auth('admin')->check())->toBeTrue()
        ->and(auth('admin')->id())->toBe($target->id);
});
