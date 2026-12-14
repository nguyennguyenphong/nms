<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\Role;

use App\Modules\Admin\Domain\Entities\Role as RoleEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class RoleViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $roleName,
        public readonly ?string $description,
        public readonly bool $isSystem,
        public readonly bool $isActive,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(RoleEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            roleName: $entity->getRoleName(),
            description: $entity->getDescription(),
            isSystem: $entity->getIsSystem(),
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
            'role_name' => $this->roleName,
            'description' => $this->description,
            'is_system' => $this->isSystem,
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
