<?php

namespace App\Providers\User;

use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Eloquent\UserRepository;
use Illuminate\Support\ServiceProvider;

class UserServiceProvider extends ServiceProvider
{
    /**
     * Summary of register
     */
    public function register(): void
    {
        // Singleton repository
        $this->app->singleton(
            UserRepositoryInterface::class,
            UserRepository::class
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
