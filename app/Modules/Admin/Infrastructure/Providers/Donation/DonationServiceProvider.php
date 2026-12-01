<?php

namespace App\Modules\Admin\Infrastructure\Providers\Donation;

use App\Modules\Admin\Infrastructure\Persistence\Observers\DonationObserver;
use App\Modules\Admin\Application\Contracts\Repositories\DonationRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\DonationRepositoryImpl;
use App\Models\Donation;
use Illuminate\Support\ServiceProvider;

class DonationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            DonationRepositoryInterface::class,
            DonationRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        Donation::observe(DonationObserver::class);
    }
}
