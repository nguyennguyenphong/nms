<?php

namespace App\Admin\Providers\Model;

use App\Admin\Observers\ModelObserver;
use App\Admin\Repositories\Contracts\ModelRepositoryInterface;
use App\Admin\Repositories\Impl\ModelRepositoryImpl;
use App\Models\Model;
use Illuminate\Support\ServiceProvider;

class ModelServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            ModelRepositoryInterface::class,
            ModelRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        Model::observe(ModelObserver::class);
    }
}
