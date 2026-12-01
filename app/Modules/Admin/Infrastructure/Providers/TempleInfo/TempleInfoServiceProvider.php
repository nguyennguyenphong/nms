<?php

namespace App\Modules\Admin\Infrastructure\Providers\TempleInfo;

use App\Models\TempleInfo;
use App\Modules\Admin\Application\Contracts\Repositories\TempleInfoRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\TempleInfoObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TempleInfoRepositoryImpl;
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
