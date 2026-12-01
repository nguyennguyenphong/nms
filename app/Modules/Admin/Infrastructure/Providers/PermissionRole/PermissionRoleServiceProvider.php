<?php

namespace App\Modules\Admin\Infrastructure\Providers\PermissionRole;

use App\Modules\Admin\Application\Contracts\Repositories\PermissionRoleRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\PermissionRoleRepositoryImpl;
use Illuminate\Support\ServiceProvider;

// use App\Modules\Admin\Domain\Entities\Role;
// use App\Modules\Admin\Infrastructure\Persistence\Observers\RoleObserver;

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
