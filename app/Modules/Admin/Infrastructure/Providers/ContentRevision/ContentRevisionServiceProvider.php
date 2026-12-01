<?php

namespace App\Modules\Admin\Infrastructure\Providers\ContentRevision;

use App\Models\ContentRevision;
use App\Modules\Admin\Application\Contracts\Repositories\ContentRevisionRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\ContentRevisionObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\ContentRevisionRepositoryImpl;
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
