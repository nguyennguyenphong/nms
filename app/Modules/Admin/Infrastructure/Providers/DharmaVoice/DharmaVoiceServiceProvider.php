<?php

namespace App\Modules\Admin\Infrastructure\Providers\DharmaVoice;

use App\Modules\Admin\Infrastructure\Persistence\Observers\DharmaVoiceCategoryObserver;
use App\Modules\Admin\Infrastructure\Persistence\Observers\DharmaVoiceObserver;
use App\Modules\Admin\Application\Contracts\Repositories\DharmaVoiceCategoryRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\DharmaVoiceRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\DharmaVoiceCategoryRepositoryImpl;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\DharmaVoiceRepositoryImpl;
use App\Models\DharmaVoice;
use App\Models\DharmaVoiceCategory;
use Illuminate\Support\ServiceProvider;

class DharmaVoiceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            DharmaVoiceCategoryRepositoryInterface::class,
            DharmaVoiceCategoryRepositoryImpl::class
        );

        $this->app->singleton(
            DharmaVoiceRepositoryInterface::class,
            DharmaVoiceRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        DharmaVoiceCategory::observe(DharmaVoiceCategoryObserver::class);
        DharmaVoice::observe(DharmaVoiceObserver::class);
    }
}
