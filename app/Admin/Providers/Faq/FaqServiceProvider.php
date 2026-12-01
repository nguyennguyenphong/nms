<?php

namespace App\Admin\Providers\Faq;

use App\Admin\Observers\FaqObserver;
use App\Admin\Repositories\Contracts\FaqRepositoryInterface;
use App\Admin\Repositories\Impl\FaqRepositoryImpl;
use App\Models\Faq;
use Illuminate\Support\ServiceProvider;

class FaqServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            FaqRepositoryInterface::class,
            FaqRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        Faq::observe(FaqObserver::class);
    }
}
