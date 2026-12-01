<?php

namespace App\Admin\Application\UseCases\VolunteerAssignment;

use App\Admin\Services\VolunteerAssignment\VolunteerAssignmentService;

class DeleteVolunteerAssignmentUseCase
{
    protected VolunteerAssignmentService $service;

    public function __construct(VolunteerAssignmentService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
