<?php

namespace App\Modules\Admin\Infrastructure\Providers\TempleNews;

use App\Modules\Admin\Infrastructure\Persistence\Observers\TempleNewsObserver;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNewsRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TempleNewsRepositoryImpl;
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
