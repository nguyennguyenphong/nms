<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\Permissions;

use App\Modules\Admin\Domain\Entities\Permission as PermissionEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class PermissionsViewModel extends BaseViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $permissionName,
        public readonly ?string $description,
        public readonly ?string $resource,
        public readonly ?string $action,
        public readonly bool|int|null $isActive,
        public readonly ?string $deletedAt,
        public readonly ?string $createdAt,
        public readonly ?string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(PermissionEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            permissionName: $entity->getPermissionName(),
            description: $entity->getDescription(),
            resource: $entity->getResource(),
            action: $entity->getAction(),
            isActive: $entity->getIsActive(),
            deletedAt: $entity->getDeletedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString(),
            updatedAt: $entity->getUpdatedAt()?->toDateTimeString(),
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
            'permission_name' => $this->permissionName,
            'description' => $this->description,
            'resource' => $this->resource,
            'action' => $this->action,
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
