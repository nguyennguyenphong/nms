<?php

namespace App\Modules\Admin\Infrastructure\Providers\TempleGalleryCategory;

use App\Modules\Admin\Infrastructure\Persistence\Observers\TempleGalleryCategoryObserver;
use App\Modules\Admin\Application\Contracts\Repositories\TempleGalleryCategoryRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TempleGalleryCategoryRepositoryImpl;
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
