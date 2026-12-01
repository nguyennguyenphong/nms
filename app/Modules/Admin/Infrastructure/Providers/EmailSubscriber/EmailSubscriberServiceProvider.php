<?php

namespace App\Modules\Admin\Infrastructure\Providers\EmailSubscriber;

use App\Models\EmailSubscriber;
use App\Modules\Admin\Application\Contracts\Repositories\EmailSubscriberRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\EmailSubscriberObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\EmailSubscriberRepositoryImpl;
use Illuminate\Support\ServiceProvider;

class EmailSubscriberServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            EmailSubscriberRepositoryInterface::class,
            EmailSubscriberRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        EmailSubscriber::observe(EmailSubscriberObserver::class);
    }
}
