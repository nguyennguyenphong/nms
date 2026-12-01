<?php

namespace App\Admin\Providers\TempleNotificationTemplate;

use App\Admin\Observers\TempleNotificationTemplateObserver;
use App\Admin\Repositories\Contracts\TempleNotificationTemplateRepositoryInterface;
use App\Admin\Repositories\Impl\TempleNotificationTemplateRepositoryImpl;
use App\Models\TempleNotificationTemplate;
use Illuminate\Support\ServiceProvider;

class TempleNotificationTemplateServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            TempleNotificationTemplateRepositoryInterface::class,
            TempleNotificationTemplateRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        TempleNotificationTemplate::observe(TempleNotificationTemplateObserver::class);
    }
}
