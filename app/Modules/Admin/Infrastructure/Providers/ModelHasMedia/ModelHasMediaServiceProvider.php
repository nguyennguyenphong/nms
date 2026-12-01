<?php

namespace App\Modules\Admin\Infrastructure\Providers\ModelHasMedia;

use App\Models\TempleModelHasMedia;
use App\Modules\Admin\Application\Contracts\Repositories\ModelHasMediaRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\ModelHasMediaObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\ModelHasMediaRepositoryImpl;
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
