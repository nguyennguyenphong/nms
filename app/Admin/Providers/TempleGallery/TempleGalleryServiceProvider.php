<?php

namespace App\Admin\Providers\TempleGallery;

use App\Admin\Observers\TempleGalleryObserver;
use App\Admin\Repositories\Contracts\TempleGalleryRepositoryInterface;
use App\Admin\Repositories\Impl\TempleGalleryRepositoryImpl;
use App\Models\TempleGallery;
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
