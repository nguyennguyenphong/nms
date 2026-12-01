<?php

namespace App\Admin\Providers\ContentSetting;

use App\Admin\Observers\ContentSettingObserver;
use App\Admin\Repositories\Contracts\ContentSettingRepositoryInterface;
use App\Admin\Repositories\Impl\ContentSettingRepositoryImpl;
use App\Models\ContentSetting;
use Illuminate\Support\ServiceProvider;

class ContentSettingServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Singleton repository
        $this->app->singleton(
            ContentSettingRepositoryInterface::class,
            ContentSettingRepositoryImpl::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Bind the observer directly to the Model class-string static variant
        // This avoids instantiating the model prematurely during bootstrapping
        ContentSetting::observe(ContentSettingObserver::class);
    }
}
