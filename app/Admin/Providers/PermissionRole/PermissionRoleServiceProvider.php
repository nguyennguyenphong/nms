<?php

namespace App\Admin\Providers\PermissionRole;

use App\Admin\Repositories\Contracts\PermissionRoleRepositoryInterface;
use App\Admin\Repositories\Impl\PermissionRoleRepositoryImpl;
use Illuminate\Support\ServiceProvider;

// use App\Admin\Domain\Entities\Role;
// use App\Admin\Observers\RoleObserver;

class PermissionRoleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind repository
        $this->app->bind(
            PermissionRoleRepositoryInterface::class,
            PermissionRoleRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        // Observe model
        // Role::observe(RoleObserver::class);
    }
}
