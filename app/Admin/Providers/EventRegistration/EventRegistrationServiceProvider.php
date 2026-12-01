<?php

namespace App\Admin\Providers\EventRegistration;

use App\Admin\Observers\EventRegistrationObserver;
use App\Admin\Repositories\Contracts\EventRegistrationRepositoryInterface;
use App\Admin\Repositories\Impl\EventRegistrationRepositoryImpl;
use App\Models\EventRegistration;
use Illuminate\Support\ServiceProvider;

class EventRegistrationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            EventRegistrationRepositoryInterface::class,
            EventRegistrationRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        EventRegistration::observe(EventRegistrationObserver::class);
    }
}
