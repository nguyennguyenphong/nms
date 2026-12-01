<?php

namespace App\Admin\Providers\User;

use App\Admin\Repositories\Contracts\UserRepositoryInterface;
use App\Admin\Repositories\Impl\UserRepositoryImpl;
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
