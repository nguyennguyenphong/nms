<?php

namespace App\Admin\Providers\Page;

use App\Admin\Observers\PageObserver;
use App\Admin\Repositories\Contracts\PageRepositoryInterface;
use App\Admin\Repositories\Impl\PageRepositoryImpl;
use App\Models\Page;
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
