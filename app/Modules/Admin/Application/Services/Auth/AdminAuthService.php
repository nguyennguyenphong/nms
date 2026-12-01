<?php

namespace App\Modules\Admin\Application\Services\Auth;

use App\Models\User;
use App\Modules\Admin\Infrastructure\Jobs\Auth\SendAdminOtpEmailJob;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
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
        if ($user->is_active !== 1) {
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
        $user = User::where('email', $email)->first();

        if (! $user || ! $user->hasAnyRole(['admin', 'superadmin'])) {
            throw ValidationException::withMessages([
                'email' => 'Tài khoản email không phải là quản trị viên hoặc không tồn tại.',
            ]);
        }

        // Generate OTP
        $otp = sprintf('%06d', random_int(0, 999999));

        // Store OTP in cache for 5 minutes
        Cache::put("admin_password_reset_otp_{$email}", [
            'otp' => $otp,
            'expires_at' => now()->addMinutes(5),
            'attempts' => 0,
        ], now()->addMinutes(10)); // Cache entry lives 10 mins to log blockages

        // Dispatch async background Queue Job to send OTP email
        SendAdminOtpEmailJob::dispatch($user, $otp, [
            'expires_in' => 5,
            'ip' => request()->ip(),
            'device' => request()->userAgent(),
            'time' => now()->toDateTimeString(),
        ]);

        // Put email into session to track reset process
        session(['admin_reset_email' => $email]);
    }

    /**
     * Verify the password reset OTP code.
     */
    public function verifyOtp(string $email, string $otp): void
    {
        $cacheKey = "admin_password_reset_otp_{$email}";
        $data = Cache::get($cacheKey);

        if (! $data) {
            throw ValidationException::withMessages([
                'otp' => 'Mã OTP không tồn tại hoặc đã hết hạn. Vui lòng yêu cầu mã mới.',
            ]);
        }

        if (now()->greaterThan($data['expires_at'])) {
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

        if ($data['otp'] !== $otp) {
            $data['attempts']++;
            Cache::put($cacheKey, $data, now()->addMinutes(10));
            throw ValidationException::withMessages([
                'otp' => 'Mã xác thực OTP không chính xác.',
            ]);
        }

        // OTP verified successfully, mark in session
        session(['admin_reset_otp_verified' => true]);
    }

    /**
     * Confirm and reset the admin password.
     */
    public function resetPassword(string $email, string $password): void
    {
        if (! session('admin_reset_otp_verified')) {
            throw ValidationException::withMessages([
                'password' => 'Vui lòng xác thực mã OTP trước khi đổi mật khẩu.',
            ]);
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'password' => 'Tài khoản không còn tồn tại.',
            ]);
        }

        $user->update([
            'password' => Hash::make($password),
            'login_attempts' => 0,
            'locked_until' => null,
        ]);

        // Clean up session and cache
        session()->forget(['admin_reset_email', 'admin_reset_otp_verified']);
        Cache::forget("admin_password_reset_otp_{$email}");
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
