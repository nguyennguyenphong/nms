<?php

namespace App\Modules\Admin\Application\UseCases\VolunteerTeam;

use App\Modules\Admin\Application\Services\VolunteerTeam\VolunteerTeamService;
use App\Modules\Admin\Domain\Entities\VolunteerTeam as VolunteerTeamEntity;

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
