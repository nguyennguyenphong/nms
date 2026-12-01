<?php

namespace App\Admin\Providers\RoleUser;

use App\Admin\Observers\RoleUserObserver;
use App\Admin\Repositories\Contracts\RoleUserRepositoryInterface;
use App\Admin\Repositories\Impl\RoleUserRepositoryImpl;
use App\Models\RoleUser;
use Illuminate\Support\ServiceProvider;

class RoleUserServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            RoleUserRepositoryInterface::class,
            RoleUserRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        RoleUser::observe(RoleUserObserver::class);
    }
}
