<?php

namespace App\Modules\Admin\Infrastructure\Providers\TempleEventCategory;

use App\Modules\Admin\Infrastructure\Persistence\Observers\TempleEventCategoryObserver;
use App\Modules\Admin\Application\Contracts\Repositories\TempleEventCategoryRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TempleEventCategoryRepositoryImpl;
use App\Models\TempleEventCategory;
use Illuminate\Support\ServiceProvider;

class TempleEventCategoryServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Singleton repository
        $this->app->singleton(
            TempleEventCategoryRepositoryInterface::class,
            TempleEventCategoryRepositoryImpl::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Bind the observer directly to the Model class-string static variant
        // This avoids instantiating the model prematurely during bootstrapping
        TempleEventCategory::observe(TempleEventCategoryObserver::class);
    }
}
