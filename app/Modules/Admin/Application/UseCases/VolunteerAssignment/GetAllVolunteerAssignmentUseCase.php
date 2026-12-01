<?php

namespace App\Modules\Admin\Application\UseCases\VolunteerAssignment;

use App\Modules\Admin\Application\Services\VolunteerAssignment\VolunteerAssignmentService;
use App\Modules\Admin\Domain\Entities\VolunteerAssignment;

class GetAllVolunteerAssignmentUseCase
{
    protected VolunteerAssignmentService $service;

    public function __construct(VolunteerAssignmentService $service)
    {
        $this->service = $service;
    }

    /** @return VolunteerAssignment[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
