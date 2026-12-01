<?php

namespace App\Admin\Providers\Role;

use App\Admin\Observers\RoleObserver;
use App\Admin\Repositories\Contracts\RoleRepositoryInterface;
use App\Admin\Repositories\Impl\RoleRepositoryImpl;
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
