<?php

namespace App\Modules\Admin\Infrastructure\Providers\TempleAbbot;

use App\Modules\Admin\Infrastructure\Persistence\Observers\TempleAbbotObserver;
use App\Modules\Admin\Application\Contracts\Repositories\TempleAbbotRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TempleAbbotRepositoryImpl;
use App\Models\TempleAbbot;
use Illuminate\Support\ServiceProvider;

class TempleAbbotServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Singleton repository
        $this->app->singleton(
            TempleAbbotRepositoryInterface::class,
            TempleAbbotRepositoryImpl::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Bind the observer directly to the Model class-string static variant
        // This avoids instantiating the model prematurely during bootstrapping
        TempleAbbot::observe(TempleAbbotObserver::class);
    }
}
