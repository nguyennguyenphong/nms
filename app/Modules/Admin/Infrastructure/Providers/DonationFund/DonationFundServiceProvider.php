<?php

namespace App\Modules\Admin\Infrastructure\Providers\DonationFund;

use App\Models\DonationFund;
use App\Modules\Admin\Application\Contracts\Repositories\DonationFundRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\DonationFundObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\DonationFundRepositoryImpl;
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
