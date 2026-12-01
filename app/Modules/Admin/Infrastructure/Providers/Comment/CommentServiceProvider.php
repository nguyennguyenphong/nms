<?php

namespace App\Modules\Admin\Infrastructure\Providers\Comment;

use App\Models\Comment;
use App\Modules\Admin\Application\Contracts\Repositories\CommentRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\CommentObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\CommentRepositoryImpl;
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
