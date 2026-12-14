<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = Auth::guard('admin')->user() ?? Auth::user();

        if (! $user || ! $user->hasAnyRole(['admin', 'superadmin'])) {
            abort(403, 'Bạn không có quyền truy cập.');
        }

        if (! $user->isActive() || $user->isLocked()) {
            Auth::guard('admin')->logout();
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            session()->forget('admin_last_activity_time');

            return redirect()->route('admin.auth.login')->with('toast', [
                'type' => 'error',
                'message' => 'Tài khoản của bạn đã bị khóa hoặc ngừng hoạt động. Vui lòng liên hệ quản trị viên.',
            ]);
        }

        // Auto-logout after inactivity (Default: 15 minutes / 900 seconds)
        $timeout = (int) config('admin.session_timeout', 900);
        $lastActivity = session('admin_last_activity_time');

        if ($lastActivity && (time() - $lastActivity > $timeout)) {
            Auth::guard('admin')->logout();
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.auth.login')->with('toast', [
                'type' => 'warning',
                'message' => 'Phiên đăng nhập đã hết hạn do không hoạt động. Vui lòng đăng nhập lại.',
            ]);
        }

        // Store/Update last activity timestamp
        session(['admin_last_activity_time' => time()]);

        return $next($request);
    }
}
