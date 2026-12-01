<?php

namespace App\Admin\Application\UseCases\VolunteerTeamMember;

use App\Admin\Domain\Entities\VolunteerTeamMember;
use App\Admin\Services\VolunteerTeamMember\VolunteerTeamMemberService;

class GetAllVolunteerTeamMemberUseCase
{
    protected VolunteerTeamMemberService $service;

    public function __construct(VolunteerTeamMemberService $service)
    {
        $this->service = $service;
    }

    /** @return VolunteerTeamMember[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
