<?php

namespace App\Admin\Providers\TempleHistoryTimeline;

use App\Admin\Observers\TempleHistoryTimelineObserver;
use App\Admin\Repositories\Contracts\TempleHistoryTimelineRepositoryInterface;
use App\Admin\Repositories\Impl\TempleHistoryTimelineRepositoryImpl;
use App\Models\TempleHistoryTimeline;
use Illuminate\Support\ServiceProvider;

class TempleHistoryTimelineServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            TempleHistoryTimelineRepositoryInterface::class,
            TempleHistoryTimelineRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        TempleHistoryTimeline::observe(TempleHistoryTimelineObserver::class);
    }
}
