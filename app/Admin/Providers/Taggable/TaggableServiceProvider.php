<?php

namespace App\Admin\Providers\Taggable;

use App\Admin\Observers\TaggableObserver;
use App\Admin\Repositories\Contracts\TaggableRepositoryInterface;
use App\Admin\Repositories\Impl\TaggableRepositoryImpl;
use App\Models\Taggable;
use Illuminate\Support\ServiceProvider;

class TaggableServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            TaggableRepositoryInterface::class,
            TaggableRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        Taggable::observe(TaggableObserver::class);
    }
}
