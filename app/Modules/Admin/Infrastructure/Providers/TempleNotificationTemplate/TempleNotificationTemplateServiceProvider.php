<?php

namespace App\Modules\Admin\Infrastructure\Providers\TempleNotificationTemplate;

use App\Modules\Admin\Infrastructure\Persistence\Observers\TempleNotificationTemplateObserver;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationTemplateRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TempleNotificationTemplateRepositoryImpl;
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
