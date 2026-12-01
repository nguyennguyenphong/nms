<?php

namespace App\Modules\Admin\Infrastructure\Providers\Setting;

use App\Models\Setting;
use App\Modules\Admin\Application\Contracts\Repositories\SettingRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\SettingObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\SettingRepositoryImpl;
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
