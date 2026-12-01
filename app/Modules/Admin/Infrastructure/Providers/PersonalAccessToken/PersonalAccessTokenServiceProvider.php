<?php

namespace App\Modules\Admin\Infrastructure\Providers\PersonalAccessToken;

use App\Models\PersonalAccessToken;
use App\Modules\Admin\Application\Contracts\Repositories\PersonalAccessTokenRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\PersonalAccessTokenObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\PersonalAccessTokenRepositoryImpl;
use Illuminate\Support\ServiceProvider;

class PersonalAccessTokenServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            PersonalAccessTokenRepositoryInterface::class,
            PersonalAccessTokenRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        PersonalAccessToken::observe(PersonalAccessTokenObserver::class);
    }
}
