<?php

namespace App\Admin\Providers\TempleMedia;

use App\Admin\Observers\TempleMediaObserver;
use App\Admin\Repositories\Contracts\TempleMediaRepositoryInterface;
use App\Admin\Repositories\Impl\TempleMediaRepositoryImpl;
use App\Models\TempleMedia;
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
