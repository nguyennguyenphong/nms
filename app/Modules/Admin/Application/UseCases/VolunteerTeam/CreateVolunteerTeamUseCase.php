<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\VolunteerTeam;

use App\Modules\Admin\Application\Services\VolunteerTeam\VolunteerTeamService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\VolunteerTeam as VolunteerTeamEntity;

class CreateVolunteerTeamUseCase extends BaseUseCase
{
    public function __construct(
        protected VolunteerTeamService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): VolunteerTeamEntity
    {
        $authId = $this->resolveAuthId();

        $entity = VolunteerTeamEntity::create(
            teamName: isset($data['team_name']) ? (string) $data['team_name'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            leaderId: isset($data['leader_id']) ? (int) $data['leader_id'] : null,
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
