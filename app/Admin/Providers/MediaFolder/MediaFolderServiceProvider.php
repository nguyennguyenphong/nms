<?php

namespace App\Admin\Providers\MediaFolder;

use App\Admin\Observers\MediaFolderObserver;
use App\Admin\Repositories\Contracts\MediaFolderRepositoryInterface;
use App\Admin\Repositories\Impl\MediaFolderRepositoryImpl;
use App\Models\TempleMediaFolder;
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
