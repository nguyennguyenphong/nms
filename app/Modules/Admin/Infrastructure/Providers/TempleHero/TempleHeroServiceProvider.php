<?php

namespace App\Modules\Admin\Infrastructure\Providers\TempleHero;

use App\Modules\Admin\Infrastructure\Persistence\Observers\TempleHeroObserver;
use App\Modules\Admin\Application\Contracts\Repositories\TempleHeroRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TempleHeroRepositoryImpl;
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
