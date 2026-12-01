<?php

namespace App\Admin\Providers\Donation;

use App\Admin\Observers\DonationObserver;
use App\Admin\Repositories\Contracts\DonationRepositoryInterface;
use App\Admin\Repositories\Impl\DonationRepositoryImpl;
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
