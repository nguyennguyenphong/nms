<?php

namespace App\Modules\Admin\Infrastructure\Providers\PrayerRequest;

use App\Models\PrayerRequest;
use App\Modules\Admin\Application\Contracts\Repositories\PrayerRequestRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\PrayerRequestObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\PrayerRequestRepositoryImpl;
use Illuminate\Support\ServiceProvider;

class PrayerRequestServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            PrayerRequestRepositoryInterface::class,
            PrayerRequestRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        PrayerRequest::observe(PrayerRequestObserver::class);
    }
}
