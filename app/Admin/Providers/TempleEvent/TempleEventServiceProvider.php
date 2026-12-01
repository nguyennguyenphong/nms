<?php

namespace App\Admin\Providers\TempleEvent;

use App\Admin\Observers\TempleEventObserver;
use App\Admin\Repositories\Contracts\TempleEventRepositoryInterface;
use App\Admin\Repositories\Impl\TempleEventRepositoryImpl;
use App\Models\TempleEvent;
use Illuminate\Support\ServiceProvider;

class TempleEventServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Singleton repository
        $this->app->singleton(
            TempleEventRepositoryInterface::class,
            TempleEventRepositoryImpl::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Bind the observer directly to the Model class-string static variant
        // This avoids instantiating the model prematurely during bootstrapping
        TempleEvent::observe(TempleEventObserver::class);
    }
}
