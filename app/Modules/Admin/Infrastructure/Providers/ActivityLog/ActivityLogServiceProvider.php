<?php

namespace App\Modules\Admin\Infrastructure\Providers\ActivityLog;

use App\Modules\Admin\Application\Contracts\Repositories\ActivityLogRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\ActivityLogRepositoryImpl;
use Illuminate\Support\ServiceProvider;

class ActivityLogServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(
            ActivityLogRepositoryInterface::class,
            ActivityLogRepositoryImpl::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
