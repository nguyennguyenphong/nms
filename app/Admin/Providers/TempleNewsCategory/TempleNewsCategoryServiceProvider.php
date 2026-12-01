<?php

namespace App\Admin\Providers\TempleNewsCategory;

use App\Admin\Observers\TempleNewsCategoryObserver;
use App\Admin\Repositories\Contracts\TempleNewsCategoryRepositoryInterface;
use App\Admin\Repositories\Impl\TempleNewsCategoryRepositoryImpl;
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
