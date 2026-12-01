<?php

namespace App\Admin\Application\UseCases\VolunteerAssignment;

use App\Admin\Domain\Entities\VolunteerAssignment as VolunteerAssignmentEntity;
use App\Admin\Services\VolunteerAssignment\VolunteerAssignmentService;

class GetVolunteerAssignmentDetailUseCase
{
    protected VolunteerAssignmentService $service;

    public function __construct(VolunteerAssignmentService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): VolunteerAssignmentEntity
    {
        return $this->service->findByCode($code);
    }
}
