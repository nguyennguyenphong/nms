<?php

namespace App\Modules\Admin\Application\Services\Auth;

use App\Domain\ValueObjects\OtpCode;
use App\Models\User;
use App\Modules\Admin\Infrastructure\Jobs\Auth\SendAdminOtpEmailJob;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminAuthService
{
    /**
     * Authenticate an administrator.
     */
    public function login(array $credentials, bool $remember = false): string
    {
        $user = User::where('email', $credentials['email'])->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'email' => 'Tài khoản email không tồn tại trong hệ thống.',
            ]);
        }

        // Check if user is locked
        if ($user->locked_until && $user->locked_until->isFuture()) {
            $diff = $user->locked_until->diffInMinutes(now());
            throw ValidationException::withMessages([
                'email' => "Tài khoản của bạn tạm thời bị khóa do nhập sai nhiều lần. Vui lòng thử lại sau {$diff} phút.",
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
                    'email' => 'Tài khoản của bạn đã bị khóa 15 phút do nhập sai mật khẩu quá 5 lần.',
                ]);
            }

            throw ValidationException::withMessages([
                'password' => 'Mật khẩu đăng nhập không chính xác.',
            ]);
        }

        // Check status
        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'email' => 'Tài khoản của bạn đang bị khóa hoặc ngưng hoạt động.',
            ]);
        }

        // Check role
        if (! $user->hasAnyRole(['admin', 'superadmin'])) {
            throw ValidationException::withMessages([
                'email' => 'Bạn không có quyền truy cập vào trang quản trị.',
            ]);
        }

        // Regenerate session first to prevent session/cookie synchronization issues
        request()->session()->regenerate();

        // Login using 'admin' guard
        if (! Auth::guard('admin')->loginUsingId($user->id, $remember)) {
            throw ValidationException::withMessages([
                'email' => 'Đăng nhập không thành công, vui lòng thử lại.',
            ]);
        }

        // Initialize admin activity session for auto-logout timer
        session(['admin_last_activity' => time()]);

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

        if (! $user || ! $user->hasAnyRole(['admin', 'superadmin'])) {
            return;
        }

        $otp = OtpCode::generate();
        $expiresAt = now()->addMinutes(5);

        Cache::put($this->passwordResetOtpCacheKey($email), [
            'otp_hash' => OtpCode::hash($otp),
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
                'otp' => 'Mã OTP không tồn tại hoặc đã hết hạn. Vui lòng yêu cầu mã mới.',
            ]);
        }

        if (now()->timestamp >= $data['expires_at']) {
            Cache::forget($cacheKey);
            throw ValidationException::withMessages([
                'otp' => 'Mã OTP đã hết hạn. Vui lòng yêu cầu mã mới.',
            ]);
        }

        if ($data['attempts'] >= 5) {
            throw ValidationException::withMessages([
                'otp' => 'Bạn đã nhập sai OTP quá 5 lần. Vui lòng yêu cầu mã mới.',
            ]);
        }

        if (! OtpCode::verify($otp, $data['otp_hash'])) {
            $data['attempts']++;
            Cache::put($cacheKey, $data, now()->addMinutes(5));
            throw ValidationException::withMessages([
                'otp' => 'Mã xác thực OTP không chính xác.',
            ]);
        }

        Cache::forget($cacheKey);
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
                'password' => 'Vui lòng xác thực mã OTP trước khi đổi mật khẩu.',
            ]);
        }

        $user = User::where('email', $email)->first();

        if (! $user || ! $user->hasAnyRole(['admin', 'superadmin'])) {
            throw ValidationException::withMessages([
                'password' => 'Tài khoản không còn đủ điều kiện để đặt lại mật khẩu.',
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
        Cache::forget($this->passwordResetOtpCacheKey($email));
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
