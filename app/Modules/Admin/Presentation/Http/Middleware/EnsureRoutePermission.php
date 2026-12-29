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
        $route = $request->route();
        $routeName = $route?->getName();
        $rawId = $request->route('id');
        $recordId = is_numeric($rawId) ? (int) $rawId : null;

        if ($user instanceof User) {
            // If the route already declares an explicit `permission:<ability>` middleware,
            // respect that exact declaration instead of conflicting suffix heuristics.
            $explicitPermission = $this->extractExplicitRoutePermission($route?->gatherMiddleware() ?? []);
            $allowed = $explicitPermission !== null
                ? $user->canDo($explicitPermission, $recordId)
                : $this->authService->canAccessRoute($user, $routeName, $request->method(), $recordId);

            if (! $allowed) {
                abort(403, __('admin.validation.accessDenied'));
            }
        }

        return $next($request);
    }

    /**
     * @param  array<int, mixed>  $middlewares
     */
    private function extractExplicitRoutePermission(array $middlewares): ?string
    {
        foreach ($middlewares as $mw) {
            if (is_string($mw) && str_starts_with($mw, 'permission:')) {
                $perm = trim(substr($mw, strlen('permission:')));
                if ($perm !== '') {
                    return $perm;
                }
            }
        }

        return null;
    }
}
