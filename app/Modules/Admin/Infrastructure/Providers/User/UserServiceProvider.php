<?php

namespace App\Modules\Admin\Infrastructure\Providers\User;

use App\Modules\Admin\Application\Contracts\Repositories\UserRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\UserRepositoryImpl;
use Illuminate\Support\ServiceProvider;

class UserServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind repository
        $this->app->bind(
            UserRepositoryInterface::class,
            UserRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        // Observe model
    }
}
