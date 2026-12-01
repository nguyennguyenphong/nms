<?php

namespace App\Admin\Providers\VolunteerAssignment;

use App\Admin\Observers\VolunteerAssignmentObserver;
use App\Admin\Repositories\Contracts\VolunteerAssignmentRepositoryInterface;
use App\Admin\Repositories\Impl\VolunteerAssignmentRepositoryImpl;
use App\Models\VolunteerAssignment;
use Illuminate\Support\ServiceProvider;

class VolunteerAssignmentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            VolunteerAssignmentRepositoryInterface::class,
            VolunteerAssignmentRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        VolunteerAssignment::observe(VolunteerAssignmentObserver::class);
    }
}
