<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\VolunteerTeam;

use App\Modules\Admin\Application\Services\VolunteerTeam\VolunteerTeamService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\VolunteerTeam as VolunteerTeamEntity;

class UpdateVolunteerTeamUseCase extends BaseUseCase
{
    public function __construct(
        protected VolunteerTeamService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): VolunteerTeamEntity
    {
        $existing = $this->service->findById($id);
        $entity = VolunteerTeamEntity::update(
            id: $existing->getId(),
            teamName: isset($data['team_name']) ? (string) $data['team_name'] : $existing->getTeamName(),
            description: isset($data['description']) ? (string) $data['description'] : $existing->getDescription(),
            leaderId: isset($data['leader_id']) ? (int) $data['leader_id'] : $existing->getLeaderId(),
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : $existing->getIsActive(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
