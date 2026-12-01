<?php

namespace App\Admin\Providers\UserRole;

use App\Admin\Repositories\Contracts\UserRoleRepositoryInterface;
use App\Admin\Repositories\Impl\UserRoleRepositoryImpl;
use Illuminate\Support\ServiceProvider;

class UserRoleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind repository
        $this->app->bind(
            UserRoleRepositoryInterface::class,
            UserRoleRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        // Observe model
    }
}
