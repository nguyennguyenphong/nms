<?php

namespace App\Admin\Providers\Buddhist;

use App\Admin\Observers\BuddhistObserver;
use App\Admin\Repositories\Contracts\BuddhistRepositoryInterface;
use App\Admin\Repositories\Impl\BuddhistRepositoryImpl;
use App\Models\Buddhist;
use Illuminate\Support\ServiceProvider;

class BuddhistServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            BuddhistRepositoryInterface::class,
            BuddhistRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        Buddhist::observe(BuddhistObserver::class);
    }
}
