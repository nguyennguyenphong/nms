<?php

namespace App\Modules\Admin\Infrastructure\Providers\TempleHistoryTimeline;

use App\Models\TempleHistoryTimeline;
use App\Modules\Admin\Application\Contracts\Repositories\TempleHistoryTimelineRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\TempleHistoryTimelineObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TempleHistoryTimelineRepositoryImpl;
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
