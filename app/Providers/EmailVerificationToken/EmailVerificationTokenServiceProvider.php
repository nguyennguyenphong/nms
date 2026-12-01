<?php

namespace App\Providers\EmailVerificationToken;

use App\Repositories\Contracts\EmailVerificationTokenRepositoryInterface;
use App\Repositories\Eloquent\EmailVerificationTokenRepository;
use Illuminate\Support\ServiceProvider;

class EmailVerificationTokenServiceProvider extends ServiceProvider
{
    /**
     * Summary of register
     */
    public function register(): void
    {
        // Singleton repository
        $this->app->singleton(
            EmailVerificationTokenRepositoryInterface::class,
            EmailVerificationTokenRepository::class
        );
    }

    /**
     * Bootstrap User-specific domain configurations (Observers, Policies, etc.)
     */
    public function boot(): void
    {
        // Observe model
        // User::observe(UserObserver::class);
    }
}
