<?php

namespace App\Modules\User\Infrastructure\Providers;

use App\Modules\User\Application\Contracts\Repositories\UserRepositoryInterface;
use App\Modules\User\Infrastructure\Persistence\Repositories\UserRepository;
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
