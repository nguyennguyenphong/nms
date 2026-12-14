<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\Model;

use App\Modules\Admin\Domain\Entities\Model as ModelEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class ModelViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $modelName,
        public readonly string $tableName,
        public readonly string $displayName,
        public readonly bool $isActive,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(ModelEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            modelName: $entity->getModelName(),
            tableName: $entity->getTableName(),
            displayName: $entity->getDisplayName(),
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
            'model_name' => $this->modelName,
            'table_name' => $this->tableName,
            'display_name' => $this->displayName,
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
