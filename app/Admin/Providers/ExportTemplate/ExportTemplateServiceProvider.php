<?php

namespace App\Admin\Providers\ExportTemplate;

use App\Admin\Repositories\Contracts\ExportTemplateRepositoryInterface;
use App\Admin\Repositories\Impl\ExportTemplateRepositoryImpl;
use Illuminate\Support\ServiceProvider;

class ExportTemplateServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            ExportTemplateRepositoryInterface::class,
            ExportTemplateRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        //
    }
}
