<?php

namespace App\Admin\Providers\PermissionModel;

use App\Admin\Observers\PermissionModelObserver;
use App\Admin\Repositories\Contracts\PermissionModelRepositoryInterface;
use App\Admin\Repositories\Impl\PermissionModelRepositoryImpl;
use App\Models\PermissionModel;
use Illuminate\Support\ServiceProvider;

class PermissionModelServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            PermissionModelRepositoryInterface::class,
            PermissionModelRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        PermissionModel::observe(PermissionModelObserver::class);
    }
}
