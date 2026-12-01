<?php

namespace App\Modules\Admin\Infrastructure\Providers\TempleEvent;

use App\Models\TempleEvent;
use App\Modules\Admin\Application\Contracts\Repositories\TempleEventRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\TempleEventObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TempleEventRepositoryImpl;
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
