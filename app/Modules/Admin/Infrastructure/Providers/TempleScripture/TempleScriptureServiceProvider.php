<?php

namespace App\Modules\Admin\Infrastructure\Providers\TempleScripture;

use App\Modules\Admin\Infrastructure\Persistence\Observers\TempleScriptureObserver;
use App\Modules\Admin\Application\Contracts\Repositories\TempleScriptureRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TempleScriptureRepositoryImpl;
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
