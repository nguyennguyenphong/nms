<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\VolunteerTeamMember;

use App\Modules\Admin\Domain\Entities\VolunteerTeamMember as VolunteerTeamMemberEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class VolunteerTeamMemberViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly int $teamId,
        public readonly int $buddhistId,
        public readonly string $joinedAt,
        public readonly ?string $leftAt,
        public readonly bool $isActive,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(VolunteerTeamMemberEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            teamId: $entity->getTeamId(),
            buddhistId: $entity->getBuddhistId(),
            joinedAt: $entity->getJoinedAt()?->toDateTimeString() ?? '',
            leftAt: $entity->getLeftAt()?->toDateTimeString(),
            isActive: $entity->getIsActive(),
            createdAt: $entity->getCreatedAt()->toDateTimeString(),
            updatedAt: $entity->getUpdatedAt()->toDateTimeString(),
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'team_id' => $this->teamId,
            'buddhist_id' => $this->buddhistId,
            'joined_at' => self::formatNullableDatetime($this->joinedAt),
            'left_at' => self::formatNullableDatetime($this->leftAt),
            'is_active' => $this->isActive,
            'created_at' => self::formatNullableDatetime($this->createdAt),
            'updated_at' => self::formatNullableDatetime($this->updatedAt),
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
        ];
    }
}
