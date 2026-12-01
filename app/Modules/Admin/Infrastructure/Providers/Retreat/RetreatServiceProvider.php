<?php

namespace App\Modules\Admin\Infrastructure\Providers\Retreat;

use App\Models\TempleRetreat;
use App\Modules\Admin\Application\Contracts\Repositories\RetreatRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\RetreatObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\RetreatRepositoryImpl;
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
