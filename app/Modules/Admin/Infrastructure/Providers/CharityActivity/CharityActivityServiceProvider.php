<?php

namespace App\Modules\Admin\Infrastructure\Providers\CharityActivity;

use App\Modules\Admin\Infrastructure\Persistence\Observers\CharityActivityObserver;
use App\Modules\Admin\Application\Contracts\Repositories\CharityActivityRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\CharityActivityRepositoryImpl;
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
