<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Middleware;

use App\Models\User;
use App\Modules\Common\Application\Services\Menu\AdminMenuService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Blocks direct URL access immediately when a menu permission is disabled or revoked.
 */
class EnsureRoleMenuAccess
{
    public function __construct(
        private readonly AdminMenuService $menuService,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('admin')->user();
        $routeName = $request->route()?->getName();

        if ($user instanceof User && ! $this->menuService->canAccessRoute($user, $routeName)) {
            abort(403, __('admin.validation.accessDenied'));
        }

        return $next($request);
    }
}
