<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\RoleUser;

use App\Modules\Admin\Domain\Entities\RoleUser as RoleUserEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class RoleUserViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly int $userId,
        public readonly int $roleId,
        public readonly string $assignedAt,
        public readonly ?int $assignedBy,
        public readonly ?string $revokedAt,
        public readonly ?int $revokedBy,
        public readonly bool $isActive,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(RoleUserEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            userId: $entity->getUserId(),
            roleId: $entity->getRoleId(),
            assignedAt: $entity->getAssignedAt()->toDateTimeString(),
            assignedBy: $entity->getAssignedBy(),
            revokedAt: $entity->getRevokedAt()?->toDateTimeString(),
            revokedBy: $entity->getRevokedBy(),
            isActive: $entity->getIsActive(),
            deletedAt: $entity->getDeletedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $entity->getUpdatedAt()?->toDateTimeString() ?? '',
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
            'user_id' => $this->userId,
            'role_id' => $this->roleId,
            'assigned_at' => self::formatNullableDatetime($this->assignedAt),
            'assigned_by' => $this->assignedBy,
            'revoked_at' => self::formatNullableDatetime($this->revokedAt),
            'revoked_by' => $this->revokedBy,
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
