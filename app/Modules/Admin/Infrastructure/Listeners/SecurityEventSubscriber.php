<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Listeners;

use App\Models\SecurityLog;
use App\Modules\Admin\Application\Services\SecurityLog\SecurityLogService;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Events\Dispatcher;

class SecurityEventSubscriber
{
    public function __construct(
        private readonly SecurityLogService $securityLogService,
    ) {}

    public function handleLogin(Login $event): void
    {
        $user = $event->user;

        $this->securityLogService->log('login', [
            'user' => $user,
            'user_id' => $user?->getAuthIdentifier(),
            'target_account' => $user?->username ?? $user?->email ?? null,
            'action' => 'LOGIN',
            'subsystem' => 'AUTHENTICATION',
            'severity' => 'INFO',
            'status' => SecurityLog::STATUS_SUCCESS,
            'description' => "Đăng nhập thành công (guard: {$event->guard})",
            'metadata' => ['guard' => $event->guard, 'remember' => $event->remember],
        ]);
    }

    public function handleFailedLogin(Failed $event): void
    {
        $targetAccount = $event->credentials['email']
            ?? $event->credentials['username']
            ?? $event->credentials['login']
            ?? 'unknown';

        $this->securityLogService->log('login_failed', [
            'user' => $event->user,
            'user_id' => $event->user?->getAuthIdentifier(),
            'target_account' => (string) $targetAccount,
            'username_snapshot' => (string) $targetAccount,
            'action' => 'LOGIN_FAILED',
            'subsystem' => 'AUTHENTICATION',
            'severity' => 'WARNING',
            'status' => SecurityLog::STATUS_FAILED,
            'status_code' => 401,
            'description' => "Đăng nhập thất bại cho tài khoản [{$targetAccount}] (guard: {$event->guard})",
            'metadata' => ['guard' => $event->guard],
        ]);
    }

    public function handleLogout(Logout $event): void
    {
        $user = $event->user;

        $this->securityLogService->log('logout', [
            'user' => $user,
            'user_id' => $user?->getAuthIdentifier(),
            'target_account' => $user?->username ?? $user?->email ?? null,
            'action' => 'LOGOUT',
            'subsystem' => 'AUTHENTICATION',
            'severity' => 'INFO',
            'status' => SecurityLog::STATUS_SUCCESS,
            'description' => "Đăng xuất khỏi hệ thống (guard: {$event->guard})",
            'metadata' => ['guard' => $event->guard],
        ]);
    }

    public function handleLockout(Lockout $event): void
    {
        $targetAccount = (string) ($event->request->input('email')
            ?? $event->request->input('username')
            ?? 'unknown');

        $this->securityLogService->log('account_lockout', [
            'target_account' => $targetAccount,
            'username_snapshot' => $targetAccount,
            'action' => 'LOCKOUT',
            'subsystem' => 'RATE_LIMIT',
            'severity' => 'SECURITY_ALERT',
            'status' => SecurityLog::STATUS_SUSPICIOUS,
            'status_code' => 429,
            'description' => "Tài khoản [{$targetAccount}] bị tạm khóa do đăng nhập sai quá nhiều lần",
        ]);
    }

    public function handlePasswordReset(PasswordReset $event): void
    {
        $user = $event->user;

        $this->securityLogService->log('password_reset', [
            'user' => $user,
            'user_id' => $user?->getAuthIdentifier(),
            'target_account' => $user?->username ?? $user?->email ?? null,
            'action' => 'PASSWORD_RESET',
            'subsystem' => 'CREDENTIALS',
            'severity' => 'WARNING',
            'status' => SecurityLog::STATUS_SUCCESS,
            'description' => 'Đặt lại mật khẩu thành công',
        ]);
    }

    public function handleRegistered(Registered $event): void
    {
        $user = $event->user;

        $this->securityLogService->log('user_registered', [
            'user' => $user,
            'user_id' => $user?->getAuthIdentifier(),
            'target_account' => $user?->username ?? $user?->email ?? null,
            'action' => 'REGISTER',
            'subsystem' => 'ACCOUNT_LIFECYCLE',
            'severity' => 'INFO',
            'status' => SecurityLog::STATUS_SUCCESS,
            'description' => 'Đăng ký tài khoản mới',
        ]);
    }

    public function subscribe(Dispatcher $events): void
    {
        $events->listen(Login::class, [self::class, 'handleLogin']);
        $events->listen(Failed::class, [self::class, 'handleFailedLogin']);
        $events->listen(Logout::class, [self::class, 'handleLogout']);
        $events->listen(Lockout::class, [self::class, 'handleLockout']);
        $events->listen(PasswordReset::class, [self::class, 'handlePasswordReset']);
        $events->listen(Registered::class, [self::class, 'handleRegistered']);
    }
}
