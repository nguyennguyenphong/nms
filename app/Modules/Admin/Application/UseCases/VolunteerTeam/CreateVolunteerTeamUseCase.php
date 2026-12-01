<?php

namespace App\Modules\Admin\Application\UseCases\VolunteerTeam;

use App\Modules\Admin\Application\Services\VolunteerTeam\VolunteerTeamService;
use App\Modules\Admin\Domain\Entities\VolunteerTeam as VolunteerTeamEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateVolunteerTeamUseCase
{
    protected VolunteerTeamService $service;

    public function __construct(VolunteerTeamService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): VolunteerTeamEntity
    {
        $entity = VolunteerTeamEntity::create(
            code: (string) Str::uuid7(),
            team_name: isset($data['team_name']) ? $data['team_name'] : null,
            description: isset($data['description']) ? $data['description'] : null,
            leader_id: isset($data['leader_id']) ? $data['leader_id'] : null,
            is_active: isset($data['is_active']) ? $data['is_active'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
