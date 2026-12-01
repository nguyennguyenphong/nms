<?php

namespace App\Admin\Providers\TempleScripture;

use App\Admin\Observers\TempleScriptureObserver;
use App\Admin\Repositories\Contracts\TempleScriptureRepositoryInterface;
use App\Admin\Repositories\Impl\TempleScriptureRepositoryImpl;
use App\Models\TempleScripture;
use Illuminate\Support\ServiceProvider;

class TempleScriptureServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            TempleScriptureRepositoryInterface::class,
            TempleScriptureRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        TempleScripture::observe(TempleScriptureObserver::class);
    }
}
