<?php

namespace App\Modules\Admin\Application\UseCases\VolunteerTeamMember;

use App\Modules\Admin\Application\Services\VolunteerTeamMember\VolunteerTeamMemberService;
use App\Modules\Admin\Domain\Entities\VolunteerTeamMember as VolunteerTeamMemberEntity;
use Illuminate\Support\Facades\Auth;

class UpdateVolunteerTeamMemberUseCase
{
    protected VolunteerTeamMemberService $service;

    public function __construct(VolunteerTeamMemberService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id, array $data): VolunteerTeamMemberEntity
    {
        $existing = $this->service->findById($id);
        $entity = VolunteerTeamMemberEntity::update(
            id: $existing->getId(),
            team_id: isset($data['team_id']) ? $data['team_id'] : $existing->getTeamId(),
            buddhist_id: isset($data['buddhist_id']) ? $data['buddhist_id'] : $existing->getBuddhistId(),
            joined_at: isset($data['joined_at']) ? $data['joined_at'] : $existing->getJoinedAt(),
            left_at: isset($data['left_at']) ? $data['left_at'] : $existing->getLeftAt(),
            is_active: isset($data['is_active']) ? $data['is_active'] : $existing->getIsActive(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
