<?php

namespace App\Admin\Providers\Bookmark;

use App\Admin\Observers\BookmarkObserver;
use App\Admin\Repositories\Contracts\BookmarkRepositoryInterface;
use App\Admin\Repositories\Impl\BookmarkRepositoryImpl;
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
