<?php

namespace App\Admin\Providers\DharmaVoice;

use App\Admin\Observers\DharmaVoiceCategoryObserver;
use App\Admin\Observers\DharmaVoiceObserver;
use App\Admin\Repositories\Contracts\DharmaVoiceCategoryRepositoryInterface;
use App\Admin\Repositories\Contracts\DharmaVoiceRepositoryInterface;
use App\Admin\Repositories\Impl\DharmaVoiceCategoryRepositoryImpl;
use App\Admin\Repositories\Impl\DharmaVoiceRepositoryImpl;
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
