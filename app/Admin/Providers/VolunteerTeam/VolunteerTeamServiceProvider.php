<?php

namespace App\Admin\Providers\VolunteerTeam;

use App\Admin\Observers\VolunteerTeamObserver;
use App\Admin\Repositories\Contracts\VolunteerTeamRepositoryInterface;
use App\Admin\Repositories\Impl\VolunteerTeamRepositoryImpl;
use App\Models\VolunteerTeam;
use Illuminate\Support\ServiceProvider;

class VolunteerTeamServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            VolunteerTeamRepositoryInterface::class,
            VolunteerTeamRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        VolunteerTeam::observe(VolunteerTeamObserver::class);
    }
}
