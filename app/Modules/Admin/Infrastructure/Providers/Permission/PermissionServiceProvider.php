<?php

namespace App\Modules\Admin\Infrastructure\Providers\Permission;

use App\Modules\Admin\Application\Contracts\Repositories\PermissionRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\PermissionRepositoryImpl;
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
