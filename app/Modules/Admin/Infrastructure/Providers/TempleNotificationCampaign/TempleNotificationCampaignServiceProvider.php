<?php

namespace App\Modules\Admin\Infrastructure\Providers\TempleNotificationCampaign;

use App\Models\TempleNotificationCampaign;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationCampaignRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\TempleNotificationCampaignObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TempleNotificationCampaignRepositoryImpl;
use Illuminate\Support\ServiceProvider;

class TempleNotificationCampaignServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            TempleNotificationCampaignRepositoryInterface::class,
            TempleNotificationCampaignRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        TempleNotificationCampaign::observe(TempleNotificationCampaignObserver::class);
    }
}
