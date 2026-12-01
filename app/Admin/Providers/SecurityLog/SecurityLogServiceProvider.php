<?php

namespace App\Admin\Providers\SecurityLog;

use App\Admin\Repositories\Contracts\SecurityLogRepositoryInterface;
use App\Admin\Repositories\Impl\SecurityLogRepositoryImpl;
use Illuminate\Support\ServiceProvider;

class SecurityLogServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            SecurityLogRepositoryInterface::class,
            SecurityLogRepositoryImpl::class
        );
    }

    public function boot(): void {}
}
