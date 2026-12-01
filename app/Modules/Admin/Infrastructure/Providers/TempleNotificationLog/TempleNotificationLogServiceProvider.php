<?php

namespace App\Modules\Admin\Infrastructure\Providers\TempleNotificationLog;

use App\Modules\Admin\Infrastructure\Persistence\Observers\TempleNotificationLogObserver;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationLogRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TempleNotificationLogRepositoryImpl;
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
