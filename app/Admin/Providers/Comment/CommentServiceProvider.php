<?php

namespace App\Admin\Providers\Comment;

use App\Admin\Observers\CommentObserver;
use App\Admin\Repositories\Contracts\CommentRepositoryInterface;
use App\Admin\Repositories\Impl\CommentRepositoryImpl;
use App\Models\Comment;
use Illuminate\Support\ServiceProvider;

class CommentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            CommentRepositoryInterface::class,
            CommentRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        Comment::observe(CommentObserver::class);
    }
}
