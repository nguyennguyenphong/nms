<?php

namespace App\Admin\Providers\DonationFund;

use App\Admin\Observers\DonationFundObserver;
use App\Admin\Repositories\Contracts\DonationFundRepositoryInterface;
use App\Admin\Repositories\Impl\DonationFundRepositoryImpl;
use App\Models\DonationFund;
use Illuminate\Support\ServiceProvider;

class DonationFundServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            DonationFundRepositoryInterface::class,
            DonationFundRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        DonationFund::observe(DonationFundObserver::class);
    }
}
