<?php

namespace App\Modules\Admin\Infrastructure\Providers\TempleTag;

use App\Modules\Admin\Infrastructure\Persistence\Observers\TempleTagObserver;
use App\Modules\Admin\Application\Contracts\Repositories\TempleTagRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TempleTagRepositoryImpl;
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
