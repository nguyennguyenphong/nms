<?php

namespace App\Admin\Providers\ActivityLog;

use App\Admin\Repositories\Contracts\ActivityLogRepositoryInterface;
use App\Admin\Repositories\Impl\ActivityLogRepositoryImpl;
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
