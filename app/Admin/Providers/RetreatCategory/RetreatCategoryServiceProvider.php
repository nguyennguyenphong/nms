<?php

namespace App\Admin\Providers\RetreatCategory;

use App\Admin\Observers\RetreatCategoryObserver;
use App\Admin\Repositories\Contracts\RetreatCategoryRepositoryInterface;
use App\Admin\Repositories\Impl\RetreatCategoryRepositoryImpl;
use App\Models\RetreatCategory;
use Illuminate\Support\ServiceProvider;

class RetreatCategoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            RetreatCategoryRepositoryInterface::class,
            RetreatCategoryRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        RetreatCategory::observe(RetreatCategoryObserver::class);
    }
}
