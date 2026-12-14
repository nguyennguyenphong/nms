<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\VolunteerTeamMember;

use App\Modules\Admin\Application\Services\VolunteerTeamMember\VolunteerTeamMemberService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\VolunteerTeamMember as VolunteerTeamMemberEntity;

class UpdateVolunteerTeamMemberUseCase extends BaseUseCase
{
    public function __construct(
        protected VolunteerTeamMemberService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): VolunteerTeamMemberEntity
    {
        $existing = $this->service->findById($id);
        $entity = VolunteerTeamMemberEntity::update(
            id: $existing->getId(),
            teamId: isset($data['team_id']) ? (int) $data['team_id'] : $existing->getTeamId(),
            buddhistId: isset($data['buddhist_id']) ? (int) $data['buddhist_id'] : $existing->getBuddhistId(),
            joinedAt: isset($data['joined_at']) ? $data['joined_at'] : $existing->getJoinedAt(),
            leftAt: isset($data['left_at']) ? $data['left_at'] : $existing->getLeftAt(),
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : $existing->getIsActive(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
