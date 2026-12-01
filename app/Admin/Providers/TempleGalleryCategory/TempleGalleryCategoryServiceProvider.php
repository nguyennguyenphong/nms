<?php

namespace App\Admin\Providers\TempleGalleryCategory;

use App\Admin\Observers\TempleGalleryCategoryObserver;
use App\Admin\Repositories\Contracts\TempleGalleryCategoryRepositoryInterface;
use App\Admin\Repositories\Impl\TempleGalleryCategoryRepositoryImpl;
use App\Models\TempleGalleryCategory;
use Illuminate\Support\ServiceProvider;

class TempleGalleryCategoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            TempleGalleryCategoryRepositoryInterface::class,
            TempleGalleryCategoryRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        TempleGalleryCategory::observe(TempleGalleryCategoryObserver::class);
    }
}
