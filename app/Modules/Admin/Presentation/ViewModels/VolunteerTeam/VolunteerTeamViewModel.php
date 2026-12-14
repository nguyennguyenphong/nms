<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\VolunteerTeam;

use App\Modules\Admin\Domain\Entities\VolunteerTeam as VolunteerTeamEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class VolunteerTeamViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $teamName,
        public readonly ?string $description,
        public readonly ?int $leaderId,
        public readonly bool $isActive,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(VolunteerTeamEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            teamName: $entity->getTeamName(),
            description: $entity->getDescription(),
            leaderId: $entity->getLeaderId(),
            isActive: $entity->getIsActive(),
            deletedAt: $entity->getDeletedAt()?->toDateTimeString(),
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
            'team_name' => $this->teamName,
            'description' => $this->description,
            'leader_id' => $this->leaderId,
            'is_active' => $this->isActive,
            'deleted_at' => self::formatNullableDatetime($this->deletedAt),
            'created_at' => self::formatNullableDatetime($this->createdAt),
            'updated_at' => self::formatNullableDatetime($this->updatedAt),
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
        ];
    }
}
