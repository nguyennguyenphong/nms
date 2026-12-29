<?php

namespace App\Modules\Admin\Infrastructure\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('system.sync-permissions', static function (User $user): bool {
            return $user->hasRole('superadmin') || $user->canDo('permissions.create');
        });

        Gate::before(static function ($user, string $ability): ?bool {
            if (! ($user instanceof User)) {
                return false;
            }

            return $user->canDo($ability) ? true : null;
        });
    }
}
