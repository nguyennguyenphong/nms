<?php

namespace App\Admin\Providers\UserSession;

use App\Admin\Observers\UserSessionObserver;
use App\Admin\Repositories\Contracts\UserSessionRepositoryInterface;
use App\Admin\Repositories\Impl\UserSessionRepositoryImpl;
use App\Models\UserSession;
use Illuminate\Support\ServiceProvider;

class UserSessionServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            UserSessionRepositoryInterface::class,
            UserSessionRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        UserSession::observe(UserSessionObserver::class);
    }
}
