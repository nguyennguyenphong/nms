<?php

namespace App\Admin\Providers\TempleScriptureCategory;

use App\Admin\Observers\TempleScriptureCategoryObserver;
use App\Admin\Repositories\Contracts\TempleScriptureCategoryRepositoryInterface;
use App\Admin\Repositories\Impl\TempleScriptureCategoryRepositoryImpl;
use App\Models\TempleScriptureCategory;
use Illuminate\Support\ServiceProvider;

class TempleScriptureCategoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            TempleScriptureCategoryRepositoryInterface::class,
            TempleScriptureCategoryRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        TempleScriptureCategory::observe(TempleScriptureCategoryObserver::class);
    }
}
