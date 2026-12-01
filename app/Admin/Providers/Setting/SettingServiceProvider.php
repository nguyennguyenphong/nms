<?php

namespace App\Admin\Providers\Setting;

use App\Admin\Observers\SettingObserver;
use App\Admin\Repositories\Contracts\SettingRepositoryInterface;
use App\Admin\Repositories\Impl\SettingRepositoryImpl;
use App\Models\Setting;
use Illuminate\Support\ServiceProvider;

class SettingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            SettingRepositoryInterface::class,
            SettingRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        Setting::observe(SettingObserver::class);
    }
}
