<?php

namespace App\Admin\Providers\Like;

use App\Admin\Observers\LikeObserver;
use App\Admin\Repositories\Contracts\LikeRepositoryInterface;
use App\Admin\Repositories\Impl\LikeRepositoryImpl;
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
