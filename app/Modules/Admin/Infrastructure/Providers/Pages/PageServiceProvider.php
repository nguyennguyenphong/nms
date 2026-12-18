<?php

namespace App\Modules\Admin\Infrastructure\Providers\Pages;

use App\Models\Page;
use App\Modules\Admin\Application\Contracts\Repositories\PageRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\PageObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\PageRepositoryImpl;
use Illuminate\Support\ServiceProvider;

class PageServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            PageRepositoryInterface::class,
            PageRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        Page::observe(PageObserver::class);
    }
}
