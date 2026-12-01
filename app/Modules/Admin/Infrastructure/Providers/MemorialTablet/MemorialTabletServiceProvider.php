<?php

namespace App\Modules\Admin\Infrastructure\Providers\MemorialTablet;

use App\Modules\Admin\Infrastructure\Persistence\Observers\MemorialTabletObserver;
use App\Modules\Admin\Application\Contracts\Repositories\MemorialTabletRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\MemorialTabletRepositoryImpl;
use App\Models\MemorialTablet;
use Illuminate\Support\ServiceProvider;

class MemorialTabletServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            MemorialTabletRepositoryInterface::class,
            MemorialTabletRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        MemorialTablet::observe(MemorialTabletObserver::class);
    }
}
