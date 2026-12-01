<?php

namespace App\Modules\Admin\Infrastructure\Providers\TempleGallery;

use App\Models\TempleGallery;
use App\Modules\Admin\Application\Contracts\Repositories\TempleGalleryRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\TempleGalleryObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TempleGalleryRepositoryImpl;
use Illuminate\Support\ServiceProvider;

class TempleGalleryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(TempleGalleryRepositoryInterface::class, function ($app) {
            return new TempleGalleryRepositoryImpl(new TempleGallery);
        });
    }

    public function boot(): void
    {
        TempleGallery::observe(TempleGalleryObserver::class);
    }
}
