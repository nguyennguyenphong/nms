<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePermission
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = Auth::guard('admin')->user() ?? Auth::user();

        if (! ($user instanceof User)) {
            abort(401);
        }

        if (! $user->canDo($permission)) {
            abort(403);
        }

        return $next($request);
    }
}
