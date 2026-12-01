<?php

namespace App\Modules\Admin\Infrastructure\Providers\Model;

use App\Modules\Admin\Infrastructure\Persistence\Observers\ModelObserver;
use App\Modules\Admin\Application\Contracts\Repositories\ModelRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\ModelRepositoryImpl;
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
