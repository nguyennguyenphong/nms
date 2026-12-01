<?php

namespace App\Admin\Application\UseCases\VolunteerAssignment;

use App\Admin\Domain\Entities\VolunteerAssignment;
use App\Admin\Services\VolunteerAssignment\VolunteerAssignmentService;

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
