<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\PermissionModel;

use App\Modules\Admin\Domain\Entities\PermissionModel as PermissionModelEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class PermissionModelViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly int $modelId,
        public readonly int $permissionId,
        public readonly ?int $recordId,
        public readonly bool $isActive,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(PermissionModelEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            modelId: $entity->getModelId(),
            permissionId: $entity->getPermissionId(),
            recordId: $entity->getRecordId(),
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
            'model_id' => $this->modelId,
            'permission_id' => $this->permissionId,
            'record_id' => $this->recordId,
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
