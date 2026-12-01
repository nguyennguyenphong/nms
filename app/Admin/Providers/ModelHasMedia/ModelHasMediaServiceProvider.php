<?php

namespace App\Admin\Providers\ModelHasMedia;

use App\Admin\Observers\ModelHasMediaObserver;
use App\Admin\Repositories\Contracts\ModelHasMediaRepositoryInterface;
use App\Admin\Repositories\Impl\ModelHasMediaRepositoryImpl;
use App\Models\TempleModelHasMedia;
use Illuminate\Support\ServiceProvider;

class ModelHasMediaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            ModelHasMediaRepositoryInterface::class,
            ModelHasMediaRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        TempleModelHasMedia::observe(ModelHasMediaObserver::class);
    }
}
