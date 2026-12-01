<?php

namespace App\Admin\Providers\EmailSubscriber;

use App\Admin\Observers\EmailSubscriberObserver;
use App\Admin\Repositories\Contracts\EmailSubscriberRepositoryInterface;
use App\Admin\Repositories\Impl\EmailSubscriberRepositoryImpl;
use App\Models\EmailSubscriber;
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
