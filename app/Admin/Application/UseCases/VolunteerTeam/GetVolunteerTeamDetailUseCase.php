<?php

namespace App\Admin\Application\UseCases\VolunteerTeam;

use App\Admin\Domain\Entities\VolunteerTeam as VolunteerTeamEntity;
use App\Admin\Services\VolunteerTeam\VolunteerTeamService;

class GetVolunteerTeamDetailUseCase
{
    protected VolunteerTeamService $service;

    public function __construct(VolunteerTeamService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): VolunteerTeamEntity
    {
        return $this->service->findByCode($code);
    }
}
