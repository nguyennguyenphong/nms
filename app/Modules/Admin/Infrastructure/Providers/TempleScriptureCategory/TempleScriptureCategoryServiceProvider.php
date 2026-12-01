<?php

namespace App\Modules\Admin\Infrastructure\Providers\TempleScriptureCategory;

use App\Models\TempleScriptureCategory;
use App\Modules\Admin\Application\Contracts\Repositories\TempleScriptureCategoryRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\TempleScriptureCategoryObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TempleScriptureCategoryRepositoryImpl;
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
