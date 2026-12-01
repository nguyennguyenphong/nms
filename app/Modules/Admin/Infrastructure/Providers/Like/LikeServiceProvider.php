<?php

namespace App\Modules\Admin\Infrastructure\Providers\Like;

use App\Modules\Admin\Infrastructure\Persistence\Observers\LikeObserver;
use App\Modules\Admin\Application\Contracts\Repositories\LikeRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\LikeRepositoryImpl;
use App\Models\Like;
use Illuminate\Support\ServiceProvider;

class LikeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            LikeRepositoryInterface::class,
            LikeRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        Like::observe(LikeObserver::class);
    }
}
