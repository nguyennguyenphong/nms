<?php

namespace App\Admin\Providers\Retreat;

use App\Admin\Observers\RetreatObserver;
use App\Admin\Repositories\Contracts\RetreatRepositoryInterface;
use App\Admin\Repositories\Impl\RetreatRepositoryImpl;
use App\Models\TempleRetreat;
use Illuminate\Support\ServiceProvider;

class RetreatServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            RetreatRepositoryInterface::class,
            RetreatRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        TempleRetreat::observe(RetreatObserver::class);
    }
}
