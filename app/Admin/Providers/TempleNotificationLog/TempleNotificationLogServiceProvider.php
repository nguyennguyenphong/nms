<?php

namespace App\Admin\Providers\TempleNotificationLog;

use App\Admin\Observers\TempleNotificationLogObserver;
use App\Admin\Repositories\Contracts\TempleNotificationLogRepositoryInterface;
use App\Admin\Repositories\Impl\TempleNotificationLogRepositoryImpl;
use App\Models\TempleNotificationLog;
use Illuminate\Support\ServiceProvider;

class TempleNotificationLogServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            TempleNotificationLogRepositoryInterface::class,
            TempleNotificationLogRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        TempleNotificationLog::observe(TempleNotificationLogObserver::class);
    }
}
