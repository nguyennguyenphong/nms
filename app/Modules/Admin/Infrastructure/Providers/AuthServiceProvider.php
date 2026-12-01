<?php

namespace App\Modules\Admin\Infrastructure\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::before(function ($user, string $ability) {
            /** @var User $user */
            return $user->canDo($ability) ? true : null;
        });
    }
}
