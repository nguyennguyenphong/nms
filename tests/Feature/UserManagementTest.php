<?php

use App\Models\Role;
use App\Models\User;
use App\Modules\Admin\Infrastructure\Mail\AdminTwoFactorOtpMail;
use App\Modules\Admin\Infrastructure\Mail\UserPasswordResetByAdminMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $superadminRole = Role::firstOrCreate(
        ['role_name' => 'superadmin'],
        ['is_system' => true, 'is_active' => true],
    );

    $this->admin = User::factory()->create([
        'username' => 'admin_master',
        'email' => 'admin.master@example.test',
        'is_active' => true,
    ]);
    $this->admin->roles()->attach($superadminRole->id, [
        'assigned_at' => now(),
        'is_active' => true,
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

    $this->get(route('admin.user.index'))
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

    // Weak passwords on create are rejected (same 8-20 char letter+digit rule as resetPassword)
    foreach (['Ab1!', 'OnlyLettersHere', '123456789', 'Abcdefgh1234567890123'] as $weakPassword) {
        $this->post(route('admin.user.store'), ($this->validPayload)([
            'username' => 'weak_pass_user',
            'email' => 'weak.pass@example.test',
            'password' => $weakPassword,
        ]))->assertSessionHasErrors('password');
    }
});

test('search filters case-insensitively without matching record ID', function () {
    $target = User::factory()->create([
        'username' => 'unique_search_user',
        'email' => 'unique.search@example.test',
        'phone' => '0987654399',
    ]);

    $this->get(route('admin.user.index', ['search' => (string) $target->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('users.data', 0)
        );

    $this->get(route('admin.user.index', ['search' => 'UNIQUE_SEARCH']))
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

    // Personal QR PNG is automatically generated on create using dated MediaStorage path and contains username
    $originalQrPath = $target->image_qr;
    expect($originalQrPath)->toStartWith(now()->format('Y/m/d').'/')
        ->and($originalQrPath)->toEndWith('.png')
        ->and($target->qrCodePayload())->toContain('username='.urlencode($target->username));
    Storage::disk('public')->assertExists($originalQrPath);

    // Unchanged payload (without password) -> info flash
    $this->put(route('admin.user.update', ['id' => $target->id]), ($this->validPayload)([
        'password' => '',
    ]))
        ->assertRedirect(route('admin.user.show', ['id' => $target->id]))
        ->assertSessionHas('type', 'info');

    $target->refresh();
    expect($target->password)->toBe($originalPasswordHash);

    // Changing username regenerates QR code with updated username payload and cleans up old QR
    $this->put(route('admin.user.update', ['id' => $target->id]), ($this->validPayload)([
        'username' => 'phattu_renamed',
        'password' => '',
        'two_factor_enabled' => true,
    ]))
        ->assertRedirect(route('admin.user.show', ['id' => $target->id]))
        ->assertSessionHas('type', 'success');

    $target->refresh();
    expect($target->two_factor_enabled)->toBeTrue()
        ->and($target->password)->toBe($originalPasswordHash)
        ->and($target->image_qr)->not->toBe($originalQrPath)
        ->and($target->image_qr)->toStartWith(now()->format('Y/m/d').'/')
        ->and($target->qrCodePayload())->toContain('username=phattu_renamed');
    Storage::disk('public')->assertMissing($originalQrPath);
    Storage::disk('public')->assertExists($target->image_qr);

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
        ->assertRedirect(route('admin.user.index'))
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
    $this->post(route('admin.user.resetPassword', ['id' => $this->admin->id]), [
        'password' => 'ResetPass123!',
    ])->assertSessionHas('type', 'error');

    Mail::assertNothingSent();

    // Reject invalid password formats (too short, missing digit, missing letter, > 20 chars)
    $this->post(route('admin.user.resetPassword', ['id' => $target->id]), [
        'password' => 'Ab1!',
    ])->assertSessionHasErrors('password');
    $this->post(route('admin.user.resetPassword', ['id' => $target->id]), [
        'password' => 'OnlyLettersPass',
    ])->assertSessionHasErrors('password');
    $this->post(route('admin.user.resetPassword', ['id' => $target->id]), [
        'password' => '1234567890',
    ])->assertSessionHasErrors('password');
    $this->post(route('admin.user.resetPassword', ['id' => $target->id]), [
        'password' => 'Abcdefgh1234567890123',
    ])->assertSessionHasErrors('password');

    // Reset target user's password with valid 8-20 char password (letters + digits + symbols)
    $this->post(route('admin.user.resetPassword', ['id' => $target->id]), [
        'password' => 'Nms@2026Pass!',
    ])->assertSessionHas('type', 'success');

    $target->refresh();
    expect(Hash::check('OldPassword123!', $target->password))->toBeFalse()
        ->and(Hash::check('Nms@2026Pass!', $target->password))->toBeTrue()
        ->and($target->remember_token)->toBeNull()
        ->and($target->locked_until)->toBeNull()
        ->and($target->login_attempts)->toBe(0);

    Mail::assertQueued(UserPasswordResetByAdminMail::class, function (UserPasswordResetByAdminMail $mail) use ($target) {
        return $mail->hasTo($target->email)
            && $mail->plainPassword === 'Nms@2026Pass!';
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

test('locked_until rejects past dates and today on user form and lock endpoint', function () {
    $target = User::factory()->create([
        'username' => 'date_guard_user',
        'email' => 'date.guard@example.test',
    ]);

    // Store with yesterday's date fails
    $this->post(route('admin.user.store'), ($this->validPayload)([
        'username' => 'past_lock_user',
        'email' => 'past.lock@example.test',
        'locked_until' => now()->subDay()->toDateTimeString(),
    ]))->assertSessionHasErrors('locked_until');

    // Update with today's date fails
    $this->put(route('admin.user.update', ['id' => $target->id]), ($this->validPayload)([
        'username' => $target->username,
        'email' => $target->email,
        'password' => '',
        'locked_until' => now()->toDateTimeString(),
    ]))->assertSessionHasErrors('locked_until');

    // Lock endpoint with today's date fails
    $this->post(route('admin.user.lock', ['id' => $target->id]), [
        'is_active' => false,
        'locked_until' => now()->endOfDay()->toDateTimeString(),
    ])->assertSessionHasErrors('locked_until');
});

test('locked or deactivated authenticated admin is automatically logged out and redirected to login', function () {
    // 1. Authenticated admin gets locked in DB -> next request redirects to login
    $this->admin->forceFill([
        'locked_until' => now()->addDay(),
    ])->save();

    $this->get(route('admin.user.index'))
        ->assertRedirect(route('admin.auth.login'))
        ->assertSessionHas('type', 'error');

    expect(auth('admin')->check())->toBeFalse();

    // 2. Superadmin locks their own account via update -> immediately logged out to login
    $superadminRole = Role::query()->where('role_name', 'superadmin')->firstOrFail();
    $superadmin = User::factory()->create([
        'username' => 'superadmin_self_lock',
        'email' => 'superadmin.selflock@example.test',
        'is_active' => true,
    ]);
    $superadmin->roles()->attach($superadminRole->id, [
        'assigned_at' => now(),
        'is_active' => true,
    ]);
    $this->actingAs($superadmin, 'admin');

    $this->put(route('admin.user.update', ['id' => $superadmin->id]), ($this->validPayload)([
        'username' => $superadmin->username,
        'email' => $superadmin->email,
        'password' => '',
        'is_active' => true,
        'locked_until' => now()->addDay()->toDateTimeString(),
    ]))
        ->assertRedirect(route('admin.auth.login'))
        ->assertSessionHas('type', 'error');

    expect(auth('admin')->check())->toBeFalse();
});
