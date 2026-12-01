<?php

namespace App\Modules\Admin\Infrastructure\Providers\PermissionModel;

use App\Modules\Admin\Infrastructure\Persistence\Observers\PermissionModelObserver;
use App\Modules\Admin\Application\Contracts\Repositories\PermissionModelRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\PermissionModelRepositoryImpl;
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
