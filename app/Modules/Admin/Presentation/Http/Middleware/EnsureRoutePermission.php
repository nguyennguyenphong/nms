<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Middleware;

use App\Models\User;
use App\Modules\Common\Application\Services\Authorization\AdminAuthorizationService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Enforces resource.action RBAC permissions uniformly across all admin routes
 * (Fail-Closed / Default-Deny for non-superadmin users).
 */
class EnsureRoutePermission
{
    public function __construct(
        private readonly AdminAuthorizationService $authService,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('admin')->user();
        $routeName = $request->route()?->getName();
        $rawId = $request->route('id');
        $recordId = is_numeric($rawId) ? (int) $rawId : null;

        if ($user instanceof User && ! $this->authService->canAccessRoute($user, $routeName, $request->method(), $recordId)) {
            abort(403, __('admin.validation.accessDenied'));
        }

        return $next($request);
    }
}
