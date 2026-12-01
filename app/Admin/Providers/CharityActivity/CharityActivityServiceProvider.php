<?php

namespace App\Admin\Providers\CharityActivity;

use App\Admin\Observers\CharityActivityObserver;
use App\Admin\Repositories\Contracts\CharityActivityRepositoryInterface;
use App\Admin\Repositories\Impl\CharityActivityRepositoryImpl;
use App\Models\CharityActivity;
use Illuminate\Support\ServiceProvider;

/**
 * Service provider for CharityActivity module.
 */
class CharityActivityServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(
            CharityActivityRepositoryInterface::class,
            CharityActivityRepositoryImpl::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Bind the observer directly to the Model class
        CharityActivity::observe(CharityActivityObserver::class);
    }
}
