<?php

namespace App\Admin\Providers\VolunteerTeamMember;

use App\Admin\Observers\VolunteerTeamMemberObserver;
use App\Admin\Repositories\Contracts\VolunteerTeamMemberRepositoryInterface;
use App\Admin\Repositories\Impl\VolunteerTeamMemberRepositoryImpl;
use App\Models\VolunteerTeamMember;
use Illuminate\Support\ServiceProvider;

class VolunteerTeamMemberServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            VolunteerTeamMemberRepositoryInterface::class,
            VolunteerTeamMemberRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        VolunteerTeamMember::observe(VolunteerTeamMemberObserver::class);
    }
}
