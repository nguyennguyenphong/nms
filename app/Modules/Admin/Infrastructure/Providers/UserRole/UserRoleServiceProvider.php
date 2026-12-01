<?php

namespace App\Modules\Admin\Infrastructure\Providers\UserRole;

use App\Modules\Admin\Application\Contracts\Repositories\UserRoleRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\UserRoleRepositoryImpl;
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
