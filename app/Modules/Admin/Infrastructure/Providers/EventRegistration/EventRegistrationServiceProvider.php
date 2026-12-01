<?php

namespace App\Modules\Admin\Infrastructure\Providers\EventRegistration;

use App\Modules\Admin\Infrastructure\Persistence\Observers\EventRegistrationObserver;
use App\Modules\Admin\Application\Contracts\Repositories\EventRegistrationRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\EventRegistrationRepositoryImpl;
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
