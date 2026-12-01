<?php

namespace App\Modules\Admin\Infrastructure\Providers\RetreatCategory;

use App\Models\RetreatCategory;
use App\Modules\Admin\Application\Contracts\Repositories\RetreatCategoryRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\RetreatCategoryObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\RetreatCategoryRepositoryImpl;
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
