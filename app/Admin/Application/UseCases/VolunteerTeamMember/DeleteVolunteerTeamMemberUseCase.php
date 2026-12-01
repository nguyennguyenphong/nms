<?php

namespace App\Admin\Application\UseCases\VolunteerTeamMember;

use App\Admin\Services\VolunteerTeamMember\VolunteerTeamMemberService;

class DeleteVolunteerTeamMemberUseCase
{
    protected VolunteerTeamMemberService $service;

    public function __construct(VolunteerTeamMemberService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
