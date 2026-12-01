<?php

namespace App\Modules\Admin\Infrastructure\Providers\Taggable;

use App\Modules\Admin\Infrastructure\Persistence\Observers\TaggableObserver;
use App\Modules\Admin\Application\Contracts\Repositories\TaggableRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TaggableRepositoryImpl;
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
