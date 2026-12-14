<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\PermissionRole;

use App\Modules\Admin\Domain\Entities\PermissionRole as PermissionRoleEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class PermissionRoleViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly int $roleId,
        public readonly int $permissionId,
        public readonly bool $isActive,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(PermissionRoleEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            roleId: $entity->getRoleId(),
            permissionId: $entity->getPermissionId(),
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
            'role_id' => $this->roleId,
            'permission_id' => $this->permissionId,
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
