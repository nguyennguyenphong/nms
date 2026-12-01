<?php

namespace App\Admin\Providers\Monastic;

use App\Admin\Observers\MonasticObserver;
use App\Admin\Repositories\Contracts\MonasticRepositoryInterface;
use App\Admin\Repositories\Impl\MonasticRepositoryImpl;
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
