<?php

namespace App\Modules\Admin\Infrastructure\Providers\TempleMedia;

use App\Models\TempleMedia;
use App\Modules\Admin\Application\Contracts\Repositories\TempleMediaRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\TempleMediaObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TempleMediaRepositoryImpl;
use Illuminate\Support\ServiceProvider;

class TempleMediaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            TempleMediaRepositoryInterface::class,
            TempleMediaRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        TempleMedia::observe(TempleMediaObserver::class);
    }
}
