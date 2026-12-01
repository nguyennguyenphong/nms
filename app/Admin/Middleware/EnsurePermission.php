<?php

namespace App\Admin\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsurePermission
{
    public function handle(Request $request, Closure $next, string $permission)
    {
        if (! Auth::check()) {
            abort(401);
        }

        /** @var User $user */
        $user = Auth::user();

        if (! $user->canDo($permission)) {
            abort(403);
        }

        return $next($request);
    }
}
