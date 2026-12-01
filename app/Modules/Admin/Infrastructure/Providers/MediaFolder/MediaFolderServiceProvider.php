<?php

namespace App\Modules\Admin\Infrastructure\Providers\MediaFolder;

use App\Models\TempleMediaFolder;
use App\Modules\Admin\Application\Contracts\Repositories\MediaFolderRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\MediaFolderObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\MediaFolderRepositoryImpl;
use Illuminate\Support\ServiceProvider;

class MediaFolderServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            MediaFolderRepositoryInterface::class,
            MediaFolderRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        TempleMediaFolder::observe(MediaFolderObserver::class);
    }
}
