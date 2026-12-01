<?php

namespace App\Modules\Admin\Infrastructure\Providers\ExportTemplate;

use App\Modules\Admin\Application\Contracts\Repositories\ExportTemplateRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\ExportTemplateRepositoryImpl;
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
