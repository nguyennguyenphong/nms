<?php

namespace App\Modules\Admin\Infrastructure\Providers\Faq;

use App\Modules\Admin\Infrastructure\Persistence\Observers\FaqObserver;
use App\Modules\Admin\Application\Contracts\Repositories\FaqRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\FaqRepositoryImpl;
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
