<?php

namespace App\Modules\Admin\Infrastructure\Providers\VolunteerTeam;

use App\Modules\Admin\Infrastructure\Persistence\Observers\VolunteerTeamObserver;
use App\Modules\Admin\Application\Contracts\Repositories\VolunteerTeamRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\VolunteerTeamRepositoryImpl;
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
