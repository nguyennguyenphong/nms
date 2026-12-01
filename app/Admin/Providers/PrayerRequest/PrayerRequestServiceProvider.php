<?php

namespace App\Admin\Providers\PrayerRequest;

use App\Admin\Observers\PrayerRequestObserver;
use App\Admin\Repositories\Contracts\PrayerRequestRepositoryInterface;
use App\Admin\Repositories\Impl\PrayerRequestRepositoryImpl;
use App\Models\PrayerRequest;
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
