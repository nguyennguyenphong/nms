<?php

namespace App\Modules\Admin\Infrastructure\Providers\VolunteerTeamMember;

use App\Models\VolunteerTeamMember;
use App\Modules\Admin\Application\Contracts\Repositories\VolunteerTeamMemberRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\VolunteerTeamMemberObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\VolunteerTeamMemberRepositoryImpl;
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
