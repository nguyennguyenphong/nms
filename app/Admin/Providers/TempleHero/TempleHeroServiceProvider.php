<?php

namespace App\Admin\Providers\TempleHero;

use App\Admin\Observers\TempleHeroObserver;
use App\Admin\Repositories\Contracts\TempleHeroRepositoryInterface;
use App\Admin\Repositories\Impl\TempleHeroRepositoryImpl;
use App\Models\TempleHero;
use Illuminate\Support\ServiceProvider;

class TempleHeroServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            TempleHeroRepositoryInterface::class,
            TempleHeroRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        TempleHero::observe(TempleHeroObserver::class);
    }
}
