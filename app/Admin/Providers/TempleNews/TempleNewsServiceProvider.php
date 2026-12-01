<?php

namespace App\Admin\Providers\TempleNews;

use App\Admin\Observers\TempleNewsObserver;
use App\Admin\Repositories\Contracts\TempleNewsRepositoryInterface;
use App\Admin\Repositories\Impl\TempleNewsRepositoryImpl;
use App\Models\TempleNews;
use Illuminate\Support\ServiceProvider;

class TempleNewsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            TempleNewsRepositoryInterface::class,
            TempleNewsRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        TempleNews::observe(TempleNewsObserver::class);
    }
}
