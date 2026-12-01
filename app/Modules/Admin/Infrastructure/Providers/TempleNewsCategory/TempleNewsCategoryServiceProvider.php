<?php

namespace App\Modules\Admin\Infrastructure\Providers\TempleNewsCategory;

use App\Modules\Admin\Infrastructure\Persistence\Observers\TempleNewsCategoryObserver;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNewsCategoryRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TempleNewsCategoryRepositoryImpl;
use App\Models\TempleNewsCategory;
use Illuminate\Support\ServiceProvider;

class TempleNewsCategoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            TempleNewsCategoryRepositoryInterface::class,
            TempleNewsCategoryRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        TempleNewsCategory::observe(TempleNewsCategoryObserver::class);
    }
}
