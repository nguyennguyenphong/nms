<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\VolunteerTeamMember;

use App\Modules\Admin\Application\Services\VolunteerTeamMember\VolunteerTeamMemberService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\VolunteerTeamMember as VolunteerTeamMemberEntity;

class CreateVolunteerTeamMemberUseCase extends BaseUseCase
{
    public function __construct(
        protected VolunteerTeamMemberService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): VolunteerTeamMemberEntity
    {
        $authId = $this->resolveAuthId();

        $entity = VolunteerTeamMemberEntity::create(
            teamId: isset($data['team_id']) ? (int) $data['team_id'] : null,
            buddhistId: isset($data['buddhist_id']) ? (int) $data['buddhist_id'] : null,
            joinedAt: isset($data['joined_at']) ? $data['joined_at'] : null,
            leftAt: isset($data['left_at']) ? $data['left_at'] : null,
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
