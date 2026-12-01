<?php

namespace App\Modules\Admin\Application\UseCases\VolunteerTeamMember;

use App\Modules\Admin\Application\Services\VolunteerTeamMember\VolunteerTeamMemberService;
use App\Modules\Admin\Domain\Entities\VolunteerTeamMember;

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
