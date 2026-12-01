<?php

namespace App\Modules\Admin\Infrastructure\Providers\VolunteerAssignment;

use App\Models\VolunteerAssignment;
use App\Modules\Admin\Application\Contracts\Repositories\VolunteerAssignmentRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\VolunteerAssignmentObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\VolunteerAssignmentRepositoryImpl;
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
