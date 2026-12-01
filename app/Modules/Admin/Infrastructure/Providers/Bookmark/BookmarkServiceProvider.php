<?php

namespace App\Modules\Admin\Infrastructure\Providers\Bookmark;

use App\Modules\Admin\Infrastructure\Persistence\Observers\BookmarkObserver;
use App\Modules\Admin\Application\Contracts\Repositories\BookmarkRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\BookmarkRepositoryImpl;
use App\Models\Bookmark;
use Illuminate\Support\ServiceProvider;

class BookmarkServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            BookmarkRepositoryInterface::class,
            BookmarkRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        Bookmark::observe(BookmarkObserver::class);
    }
}
