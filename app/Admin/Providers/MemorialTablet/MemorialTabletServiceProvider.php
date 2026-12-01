<?php

namespace App\Admin\Providers\MemorialTablet;

use App\Admin\Observers\MemorialTabletObserver;
use App\Admin\Repositories\Contracts\MemorialTabletRepositoryInterface;
use App\Admin\Repositories\Impl\MemorialTabletRepositoryImpl;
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
