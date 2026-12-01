<?php

namespace App\Modules\Admin\Infrastructure\Providers\RoleUser;

use App\Modules\Admin\Infrastructure\Persistence\Observers\RoleUserObserver;
use App\Modules\Admin\Application\Contracts\Repositories\RoleUserRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\RoleUserRepositoryImpl;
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
