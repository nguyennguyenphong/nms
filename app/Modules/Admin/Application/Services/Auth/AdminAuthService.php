<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Auth;

use App\Helpers\DateTimeHelper;
use App\Models\User;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Infrastructure\Jobs\Auth\SendAdminOtpEmailJob;
use App\Modules\Admin\Infrastructure\Mail\AdminTwoFactorOtpMail;
use App\Modules\Common\Application\Services\Authorization\AdminAuthorizationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminAuthService extends BaseService
{
    /**
     * Authenticate an administrator.
     *
     * @param  array<string, mixed>  $credentials
     */
    public function login(array $credentials, bool $remember = false): string
    {
        $user = User::where('email', $credentials['email'])->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'email' => __('admin.validation.emailNotFound'),
            ]);
        }

        // Reset expired lockout counter so user gets a fresh set of attempts
        if ($user->locked_until && $user->locked_until->isPast()) {
            $user->update([
                'login_attempts' => 0,
                'locked_until' => null,
            ]);
        }

        // Check if user is locked
        if ($user->locked_until && $user->locked_until->isFuture()) {
            $diff = max(1, (int) ceil(now()->diffInMinutes($user->locked_until, false)));
            throw ValidationException::withMessages([
                'email' => __('admin.validation.accountLocked', ['minutes' => $diff]),
            ]);
        }

        // Check password and status
        if (! Hash::check($credentials['password'], $user->password)) {
            $user->increment('login_attempts');

            if ($user->login_attempts >= 5) {
                $user->update([
                    'locked_until' => now()->addMinutes(15),
                ]);
                throw ValidationException::withMessages([
                    'email' => __('admin.validation.accountLocked', ['minutes' => 15]),
                ]);
            }

            throw ValidationException::withMessages([
                'password' => __('admin.validation.passwordIncorrect'),
            ]);
        }

        // Check status
        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'email' => __('admin.validation.accountInactive'),
            ]);
        }

        // Check active administrative role / permission / menu eligibility
        if (! app(AdminAuthorizationService::class)->canAuthenticateAdmin($user)) {
            throw ValidationException::withMessages([
                'email' => __('admin.validation.accessDenied'),
            ]);
        }

        // Enforce 2FA OTP challenge when enabled
        if ($user->two_factor_enabled) {
            $this->issueTwoFactorChallenge($user, $remember);

            return route('admin.auth.twoFactorChallenge');
        }

        return $this->completeAdminLogin($user, $remember);
    }

    public function verifyTwoFactorChallenge(string $otpCode): string
    {
        $userId = session('admin_2fa_pending_user_id');
        if (! $userId) {
            throw ValidationException::withMessages([
                'otp' => __('admin.validation.otpInvalid'),
            ]);
        }

        $cacheKey = 'admin_2fa_otp_'.$userId;
        $hashedOtp = Cache::get($cacheKey);
        if (! is_string($hashedOtp) || ! Hash::check(trim($otpCode), $hashedOtp)) {
            throw ValidationException::withMessages([
                'otp' => __('admin.validation.otpInvalid'),
            ]);
        }

        $user = User::query()->whereKey((int) $userId)->first();
        if (! $user || ! app(AdminAuthorizationService::class)->canAuthenticateAdmin($user)) {
            session()->forget(['admin_2fa_pending_user_id', 'admin_2fa_remember', 'admin_2fa_email']);
            Cache::forget($cacheKey);
            throw ValidationException::withMessages([
                'otp' => __('admin.validation.accountInactive'),
            ]);
        }

        $remember = (bool) session('admin_2fa_remember', false);
        Cache::forget($cacheKey);
        session()->forget(['admin_2fa_pending_user_id', 'admin_2fa_remember', 'admin_2fa_email']);

        return $this->completeAdminLogin($user, $remember);
    }

    public function resendTwoFactorOtp(): void
    {
        $userId = session('admin_2fa_pending_user_id');
        $remember = (bool) session('admin_2fa_remember', false);

        if (! $userId) {
            throw ValidationException::withMessages([
                'otp' => __('admin.validation.otpInvalid'),
            ]);
        }

        $user = User::query()->whereKey((int) $userId)->firstOrFail();
        $this->issueTwoFactorChallenge($user, $remember);
    }

    private function issueTwoFactorChallenge(User $user, bool $remember): void
    {
        $otp = (string) random_int(100000, 999999);

        Cache::put('admin_2fa_otp_'.$user->id, Hash::make($otp), now()->addMinutes(5));
        session([
            'admin_2fa_pending_user_id' => $user->id,
            'admin_2fa_remember' => $remember,
            'admin_2fa_email' => $user->email,
        ]);

        Mail::to($user->email)->send(new AdminTwoFactorOtpMail($user, $otp, [
            'expires_in' => 5,
            'ip' => request()->ip(),
            'time' => DateTimeHelper::formatDateTime(now()),
        ]));
    }

    private function completeAdminLogin(User $user, bool $remember): string
    {
        // Login using 'admin' guard
        if (! Auth::guard('admin')->loginUsingId($user->id, $remember)) {
            throw ValidationException::withMessages([
                'email' => __('admin.validation.loginFailed'),
            ]);
        }

        // Regenerate session after login to prevent session fixation
        request()->session()->regenerate();

        // Initialize admin activity session for auto-logout timer (matches AdminMiddleware)
        session(['admin_last_activity_time' => time()]);

        // Reset login attempts
        $user->update([
            'login_attempts' => 0,
            'locked_until' => null,
            'last_login_at' => now(),
            'last_login_ip' => request()->ip(),
        ]);

        return route('admin.dashboard.index');
    }

    /**
     * Send password reset OTP email.
     */
    public function sendPasswordResetOtp(string $email): void
    {
        $email = Str::lower(trim($email));
        session()->forget([
            'admin_reset_otp_verified',
            'admin_reset_otp_verified_until',
        ]);
        session(['admin_reset_email' => $email]);

        $user = User::query()->where('email', $email)->first();

        if (! $user || ! app(AdminAuthorizationService::class)->canAuthenticateAdmin($user)) {
            return;
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(5);

        Cache::put($this->passwordResetOtpCacheKey($email), [
            'otp_hash' => Hash::make($otp),
            'expires_at' => $expiresAt->timestamp,
            'attempts' => 0,
        ], $expiresAt);

        SendAdminOtpEmailJob::dispatch($user, $otp, [
            'expires_in' => 5,
            'ip' => request()->ip(),
            'device' => request()->userAgent(),
            'time' => now()->toDateTimeString(),
        ]);
    }

    /**
     * Verify the password reset OTP code.
     */
    public function verifyOtp(string $email, string $otp): void
    {
        $cacheKey = $this->passwordResetOtpCacheKey($email);
        $data = Cache::get($cacheKey);

        if (! $data) {
            throw ValidationException::withMessages([
                'otp' => __('admin.validation.otpNotFound'),
            ]);
        }

        if (now()->timestamp >= $data['expires_at']) {
            $this->forgetCacheKeys($cacheKey);
            throw ValidationException::withMessages([
                'otp' => __('admin.validation.otpExpired'),
            ]);
        }

        if ($data['attempts'] >= 5) {
            throw ValidationException::withMessages([
                'otp' => __('admin.validation.tooManyAttempts'),
            ]);
        }

        if (! Hash::check($otp, $data['otp_hash'])) {
            $data['attempts']++;
            Cache::put($cacheKey, $data, now()->addMinutes(5));
            throw ValidationException::withMessages([
                'otp' => __('admin.validation.otpIncorrect'),
            ]);
        }

        $this->forgetCacheKeys($cacheKey);
        session([
            'admin_reset_otp_verified' => true,
            'admin_reset_otp_verified_until' => now()->addMinutes(5)->timestamp,
        ]);
    }

    /**
     * Determine whether the current session can reset an administrator password.
     */
    public function canResetPassword(): bool
    {
        $expiresAt = session('admin_reset_otp_verified_until');

        if (
            ! session('admin_reset_email')
            || ! session('admin_reset_otp_verified')
            || ! is_numeric($expiresAt)
            || now()->timestamp >= (int) $expiresAt
        ) {
            session()->forget([
                'admin_reset_otp_verified',
                'admin_reset_otp_verified_until',
            ]);

            return false;
        }

        return true;
    }

    /**
     * Confirm and reset the admin password.
     */
    public function resetPassword(string $email, string $password): void
    {
        if (! $this->canResetPassword()) {
            throw ValidationException::withMessages([
                'password' => __('admin.validation.verifyOtpBeforeResetPassword'),
            ]);
        }

        $user = User::where('email', $email)->first();

        if (! $user || ! app(AdminAuthorizationService::class)->canAuthenticateAdmin($user)) {
            throw ValidationException::withMessages([
                'password' => __('admin.validation.accountInactive'),
            ]);
        }

        $user->update([
            'password' => Hash::make($password),
            'login_attempts' => 0,
            'locked_until' => null,
        ]);

        // Clean up session and cache
        session()->forget([
            'admin_reset_email',
            'admin_reset_otp_verified',
            'admin_reset_otp_verified_until',
        ]);
        $this->forgetCacheKeys($this->passwordResetOtpCacheKey($email));
    }

    private function passwordResetOtpCacheKey(string $email): string
    {
        return 'admin_password_reset_otp_'.hash('sha256', Str::lower($email));
    }

    /**
     * Log out the authenticated administrator.
     */
    public function logout(): void
    {
        Auth::guard('admin')->logout();
        session()->forget('admin_last_activity');
    }
}
