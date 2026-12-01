<?php

namespace App\Admin\Providers\TempleNotificationCampaign;

use App\Admin\Observers\TempleNotificationCampaignObserver;
use App\Admin\Repositories\Contracts\TempleNotificationCampaignRepositoryInterface;
use App\Admin\Repositories\Impl\TempleNotificationCampaignRepositoryImpl;
use App\Models\TempleNotificationCampaign;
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
