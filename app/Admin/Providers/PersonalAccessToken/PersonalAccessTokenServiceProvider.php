<?php

namespace App\Admin\Providers\PersonalAccessToken;

use App\Admin\Observers\PersonalAccessTokenObserver;
use App\Admin\Repositories\Contracts\PersonalAccessTokenRepositoryInterface;
use App\Admin\Repositories\Impl\PersonalAccessTokenRepositoryImpl;
use App\Models\PersonalAccessToken;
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
