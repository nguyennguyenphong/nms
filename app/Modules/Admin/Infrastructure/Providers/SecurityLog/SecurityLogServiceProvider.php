<?php

namespace App\Modules\Admin\Infrastructure\Providers\SecurityLog;

use App\Modules\Admin\Application\Contracts\Repositories\SecurityLogRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\SecurityLogRepositoryImpl;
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
