<?php

namespace App\Modules\Admin\Infrastructure\Providers\Monastic;

use App\Modules\Admin\Infrastructure\Persistence\Observers\MonasticObserver;
use App\Modules\Admin\Application\Contracts\Repositories\MonasticRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\MonasticRepositoryImpl;
use App\Models\Monastic;
use Illuminate\Support\ServiceProvider;

class MonasticServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            MonasticRepositoryInterface::class,
            MonasticRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        Monastic::observe(MonasticObserver::class);
    }
}
