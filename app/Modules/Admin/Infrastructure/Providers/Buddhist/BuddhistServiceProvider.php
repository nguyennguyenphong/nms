<?php

namespace App\Modules\Admin\Infrastructure\Providers\Buddhist;

use App\Models\Buddhist;
use App\Modules\Admin\Application\Contracts\Repositories\BuddhistRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\BuddhistObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\BuddhistRepositoryImpl;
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
