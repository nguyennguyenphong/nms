<?php

namespace App\Admin\Providers\TempleInfo;

use App\Admin\Observers\TempleInfoObserver;
use App\Admin\Repositories\Contracts\TempleInfoRepositoryInterface;
use App\Admin\Repositories\Impl\TempleInfoRepositoryImpl;
use App\Models\TempleInfo;
use Illuminate\Support\ServiceProvider;

class TempleInfoServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Singleton repository
        $this->app->singleton(
            TempleInfoRepositoryInterface::class,
            TempleInfoRepositoryImpl::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Bind the observer directly to the Model class-string static variant
        // This avoids instantiating the model prematurely during bootstrapping
        TempleInfo::observe(TempleInfoObserver::class);
    }
}
