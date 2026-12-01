<?php

namespace App\Modules\Admin\Presentation\ViewModels\VolunteerTeamMember;

class VolunteerTeamMemberViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?int $team_id,
        public readonly ?int $buddhist_id,
        public readonly ?string $joined_at,
        public readonly ?string $left_at,
        public readonly ?int $is_active,
        public readonly ?string $created_at,
        public readonly ?string $updated_at,
        public readonly ?int $created_by,
        public readonly ?int $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $created_code,
        public readonly ?string $updated_name,
        public readonly ?string $updated_code
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            team_id: $entity->getTeamId(),
            buddhist_id: $entity->getBuddhistId(),
            joined_at: $entity->getJoinedAt()?->toDateTimeString(),
            left_at: $entity->getLeftAt()?->toDateTimeString(),
            is_active: $entity->getIsActive(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            created_code: $entity->getCreatedCode(),
            updated_name: $entity->getUpdatedName(),
            updated_code: $entity->getUpdatedCode()
        );
    }
}
