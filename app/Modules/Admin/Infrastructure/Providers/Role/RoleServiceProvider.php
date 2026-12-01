<?php

namespace App\Modules\Admin\Infrastructure\Providers\Role;

use App\Modules\Admin\Infrastructure\Persistence\Observers\RoleObserver;
use App\Modules\Admin\Application\Contracts\Repositories\RoleRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\RoleRepositoryImpl;
// use App\Models\Role;
use Illuminate\Support\ServiceProvider;

class RoleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Singleton repository
        $this->app->singleton(
            RoleRepositoryInterface::class,
            RoleRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        // Observe model
        // Role::observe(RoleObserver::class);
    }
}
