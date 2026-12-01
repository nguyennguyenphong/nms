<?php

namespace App\Admin\Providers\TempleTag;

use App\Admin\Observers\TempleTagObserver;
use App\Admin\Repositories\Contracts\TempleTagRepositoryInterface;
use App\Admin\Repositories\Impl\TempleTagRepositoryImpl;
use App\Models\TempleTag;
use Illuminate\Support\ServiceProvider;

class TempleTagServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            TempleTagRepositoryInterface::class,
            TempleTagRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        TempleTag::observe(TempleTagObserver::class);
    }
}
