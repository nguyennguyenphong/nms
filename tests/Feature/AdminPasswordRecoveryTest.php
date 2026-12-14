<?php

use App\Modules\Admin\Infrastructure\Mail\AdminResetPasswordMail;
use App\Models\Role;
use App\Models\User;
use App\Modules\Admin\Infrastructure\Jobs\Auth\SendAdminOtpEmailJob;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Queue;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    Cache::flush();

    Role::firstOrCreate([
        'id' => 'admin',
        'role_name' => 'admin',
        'is_active' => true,
    ]);
});

it('renders admin login and password recovery pages with Inertia', function () {
    $this->get(route('admin.auth.login'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('admin/auth/login'));

    $this->get(route('admin.auth.forgotPassword'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('admin/auth/forgot-password'));

    $this->get(route('admin.auth.verifyOtp'))
        ->assertRedirect(route('admin.auth.forgotPassword'));

    $this->get(route('admin.auth.confirmPassword'))
        ->assertRedirect(route('admin.auth.forgotPassword'));
});

it('completes an administrator password reset after OTP verification', function () {
    $admin = User::factory()->create();
    $admin->roles()->attach(Role::query()->where('role_name', 'admin')->value('id'));
    Queue::fake([SendAdminOtpEmailJob::class]);

    $this->post(route('admin.auth.forgotPassword.post'), ['email' => $admin->email])
        ->assertRedirect(route('admin.auth.verifyOtp'))
        ->assertSessionHas('admin_reset_email', $admin->email);

    $otp = null;
    Queue::assertPushed(SendAdminOtpEmailJob::class, function (SendAdminOtpEmailJob $job) use ($admin, &$otp): bool {
        $otp = $job->otp;

        return $job->user->is($admin);
    });

    expect($otp)->toBeString();

    $this->get(route('admin.auth.verifyOtp'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/auth/verify-otp')
            ->where('email', $admin->email)
        );

    $this->post(route('admin.auth.verifyOtp.post'), ['otp' => $otp])
        ->assertRedirect(route('admin.auth.confirmPassword'));

    $this->get(route('admin.auth.confirmPassword'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('admin/auth/confirm-password'));

    $this->from(route('admin.auth.confirmPassword'))
        ->post(route('admin.auth.confirmPassword.post'), [
            'password' => 'updated-secure-password',
            'password_confirmation' => 'different-secure-password',
        ])
        ->assertRedirect(route('admin.auth.confirmPassword'))
        ->assertSessionHasErrors('password_confirmation');

    $this->post(route('admin.auth.confirmPassword.post'), [
        'password' => 'updated-secure-password',
        'password_confirmation' => 'updated-secure-password',
    ])->assertRedirect(route('admin.auth.login'));

    expect(Hash::check('updated-secure-password', $admin->fresh()->password))->toBeTrue();
    expect(session()->has('admin_reset_email'))->toBeFalse();
});

it('does not disclose whether a submitted email belongs to an administrator', function () {
    $user = User::factory()->create();
    Queue::fake([SendAdminOtpEmailJob::class]);

    $this->post(route('admin.auth.forgotPassword.post'), ['email' => 'unknown@example.test'])
        ->assertRedirect(route('admin.auth.verifyOtp'))
        ->assertSessionHas('admin_reset_email', 'unknown@example.test');

    $this->post(route('admin.auth.forgotPassword.post'), ['email' => $user->email])
        ->assertRedirect(route('admin.auth.verifyOtp'))
        ->assertSessionHas('admin_reset_email', $user->email);

    Queue::assertNotPushed(SendAdminOtpEmailJob::class);
});

it('rejects an OTP after its five minute expiry', function () {
    $admin = User::factory()->create();
    $admin->roles()->attach(Role::query()->where('role_name', 'admin')->value('id'));
    Queue::fake([SendAdminOtpEmailJob::class]);

    $this->post(route('admin.auth.forgotPassword.post'), ['email' => $admin->email]);

    $otp = null;
    Queue::assertPushed(SendAdminOtpEmailJob::class, function (SendAdminOtpEmailJob $job) use (&$otp): bool {
        $otp = $job->otp;

        return true;
    });

    $this->travel(6)->minutes();

    $this->post(route('admin.auth.verifyOtp.post'), ['otp' => $otp])
        ->assertSessionHasErrors('otp');
});

it('expires reset authorization five minutes after a valid OTP', function () {
    $admin = User::factory()->create();
    $admin->roles()->attach(Role::query()->where('role_name', 'admin')->value('id'));
    Queue::fake([SendAdminOtpEmailJob::class]);

    $this->post(route('admin.auth.forgotPassword.post'), ['email' => $admin->email]);

    $otp = null;
    Queue::assertPushed(SendAdminOtpEmailJob::class, function (SendAdminOtpEmailJob $job) use (&$otp): bool {
        $otp = $job->otp;

        return true;
    });

    $this->post(route('admin.auth.verifyOtp.post'), ['otp' => $otp])
        ->assertRedirect(route('admin.auth.confirmPassword'));

    $this->travel(6)->minutes();

    $this->get(route('admin.auth.confirmPassword'))
        ->assertRedirect(route('admin.auth.forgotPassword'));
});

it('renders the OTP email while escaping account-provided content', function () {
    $admin = User::factory()->create([
        'username' => '<script>alert(1)</script>',
    ]);

    $html = (new AdminResetPasswordMail($admin, '123456'))->render();

    expect($html)
        ->toContain('&lt;script&gt;')
        ->not->toContain('<script>alert(1)</script>');
});
