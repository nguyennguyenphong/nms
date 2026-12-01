<?php

namespace App\Admin\Providers\Permission;

use App\Admin\Repositories\Contracts\PermissionRepositoryInterface;
use App\Admin\Repositories\Impl\PermissionRepositoryImpl;
use Illuminate\Support\ServiceProvider;

class PermissionServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind repository
        $this->app->bind(
            PermissionRepositoryInterface::class,
            PermissionRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        // Observe model
        // Role::observe(RoleObserver::class);
    }
}
