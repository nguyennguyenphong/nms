<?php

namespace App\Providers;

use App\Modules\User\Infrastructure\Providers\EmailVerificationTokenServiceProvider;
use App\Modules\User\Infrastructure\Providers\UserServiceProvider;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        /**
         * Registering the service providers for the repositories. This will allow us to use the repositories in our controllers and other parts of the application.
         */
        $this->app->register(UserServiceProvider::class);

        /**
         * Registering the service providers for the email verification token repository. This will allow us to use the email verification token repository in our controllers and other parts of the application.
         */
        $this->app->register(EmailVerificationTokenServiceProvider::class);
    }
}
