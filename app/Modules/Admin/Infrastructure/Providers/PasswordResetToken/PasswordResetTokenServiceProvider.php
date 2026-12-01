<?php

namespace App\Modules\Admin\Infrastructure\Providers\PasswordResetToken;

use App\Modules\Admin\Infrastructure\Persistence\Observers\PasswordResetTokenObserver;
use App\Modules\Admin\Application\Contracts\Repositories\PasswordResetTokenRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\PasswordResetTokenRepositoryImpl;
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
