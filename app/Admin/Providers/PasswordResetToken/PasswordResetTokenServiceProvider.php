<?php

namespace App\Admin\Providers\PasswordResetToken;

use App\Admin\Observers\PasswordResetTokenObserver;
use App\Admin\Repositories\Contracts\PasswordResetTokenRepositoryInterface;
use App\Admin\Repositories\Impl\PasswordResetTokenRepositoryImpl;
use App\Models\PasswordResetToken;
use Illuminate\Support\ServiceProvider;

class PasswordResetTokenServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            PasswordResetTokenRepositoryInterface::class,
            PasswordResetTokenRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        PasswordResetToken::observe(PasswordResetTokenObserver::class);
    }
}
