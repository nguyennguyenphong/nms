<?php

namespace App\Admin\Providers\ContentRevision;

use App\Admin\Observers\ContentRevisionObserver;
use App\Admin\Repositories\Contracts\ContentRevisionRepositoryInterface;
use App\Admin\Repositories\Impl\ContentRevisionRepositoryImpl;
use App\Models\ContentRevision;
use Illuminate\Support\ServiceProvider;

class ContentRevisionServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            ContentRevisionRepositoryInterface::class,
            ContentRevisionRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        ContentRevision::observe(ContentRevisionObserver::class);
    }
}
