<?php

namespace App\Modules\Admin\Infrastructure\Providers\UserSession;

use App\Modules\Admin\Infrastructure\Persistence\Observers\UserSessionObserver;
use App\Modules\Admin\Application\Contracts\Repositories\UserSessionRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\UserSessionRepositoryImpl;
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
