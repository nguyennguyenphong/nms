<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Middleware;

use App\Models\User;
use App\Modules\Common\Application\Services\Authorization\AdminAuthorizationService;
use App\Modules\Common\Infrastructure\Support\Http\SafeRedirectResolver;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('admin')->user() ?? Auth::user();

        if (! ($user instanceof User)) {
            abort(403, 'Bạn không có quyền truy cập.');
        }

        $timeout = (int) config('admin.session_timeout', 900);
        $lastActivity = session('admin_last_activity_time');
        $isInactiveOrLocked = ! $user->isActive() || $user->isLocked();
        $isTimedOut = ! $isInactiveOrLocked && $lastActivity && (time() - (int) $lastActivity > $timeout);

        if ($isInactiveOrLocked || $isTimedOut) {
            $type = $isInactiveOrLocked ? 'error' : 'warning';
            $msg = $isInactiveOrLocked
                ? 'Tài khoản của bạn đã bị khóa hoặc ngừng hoạt động. Vui lòng liên hệ quản trị viên.'
                : 'Phiên đăng nhập đã hết hạn do không hoạt động. Vui lòng đăng nhập lại.';

            return $this->forceLogoutWithToast($request, $type, $msg);
        }

        if (! app(AdminAuthorizationService::class)->canAuthenticateAdmin($user)) {
            abort(403, 'Bạn không có quyền truy cập.');
        }

        session(['admin_last_activity_time' => time()]);

        return $next($request);
    }

    private function forceLogoutWithToast(Request $request, string $type, string $message): Response
    {
        $reason = $type === 'warning' ? 'timeout' : 'account_restricted';
        $loginUrl = SafeRedirectResolver::buildLoginRedirectUrl($request, 'admin.auth.login', $reason);

        Auth::guard('admin')->logout();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        session()->forget('admin_last_activity_time');

        return redirect()->to($loginUrl)->with([
            'type' => $type,
            'message' => $message,
        ]);
    }
}
