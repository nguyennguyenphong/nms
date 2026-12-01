<?php

namespace App\Admin\Providers\TempleNotificationCategory;

use App\Admin\Observers\TempleNotificationCategoryObserver;
use App\Admin\Repositories\Contracts\TempleNotificationCategoryRepositoryInterface;
use App\Admin\Repositories\Impl\TempleNotificationCategoryRepositoryImpl;
use App\Models\TempleNotificationCategory;
use Illuminate\Support\ServiceProvider;

class TempleNotificationCategoryServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Singleton repository
        $this->app->singleton(
            TempleNotificationCategoryRepositoryInterface::class,
            TempleNotificationCategoryRepositoryImpl::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Bind the observer directly to the Model class-string static variant
        // This avoids instantiating the model prematurely during bootstrapping
        TempleNotificationCategory::observe(TempleNotificationCategoryObserver::class);
    }
}
