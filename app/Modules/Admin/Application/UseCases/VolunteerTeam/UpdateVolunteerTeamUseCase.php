<?php

namespace App\Modules\Admin\Application\UseCases\VolunteerTeam;

use App\Modules\Admin\Application\Services\VolunteerTeam\VolunteerTeamService;
use App\Modules\Admin\Domain\Entities\VolunteerTeam as VolunteerTeamEntity;
use Illuminate\Support\Facades\Auth;

class UpdateVolunteerTeamUseCase
{
    protected VolunteerTeamService $service;

    public function __construct(VolunteerTeamService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): VolunteerTeamEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = VolunteerTeamEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            team_name: isset($data['team_name']) ? $data['team_name'] : $existing->getTeamName(),
            description: isset($data['description']) ? $data['description'] : $existing->getDescription(),
            leader_id: isset($data['leader_id']) ? $data['leader_id'] : $existing->getLeaderId(),
            is_active: isset($data['is_active']) ? $data['is_active'] : $existing->getIsActive(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
