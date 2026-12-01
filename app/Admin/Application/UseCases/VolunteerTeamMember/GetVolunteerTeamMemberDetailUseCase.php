<?php

namespace App\Admin\Application\UseCases\VolunteerTeamMember;

use App\Admin\Domain\Entities\VolunteerTeamMember as VolunteerTeamMemberEntity;
use App\Admin\Services\VolunteerTeamMember\VolunteerTeamMemberService;

class GetVolunteerTeamMemberDetailUseCase
{
    protected VolunteerTeamMemberService $service;

    public function __construct(VolunteerTeamMemberService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): VolunteerTeamMemberEntity
    {
        return $this->service->findById($id);
    }
}
