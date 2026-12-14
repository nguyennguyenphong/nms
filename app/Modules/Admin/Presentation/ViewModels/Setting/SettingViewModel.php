<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\Setting;

use App\Modules\Admin\Domain\Entities\Setting as SettingEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class SettingViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $keyName,
        public readonly ?string $value,
        public readonly string $type,
        public readonly string $groupName,
        public readonly ?string $description,
        public readonly bool $isEncrypted,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(SettingEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            keyName: $entity->getKeyName(),
            value: $entity->getValue(),
            type: $entity->getType(),
            groupName: $entity->getGroupName(),
            description: $entity->getDescription(),
            isEncrypted: $entity->getIsEncrypted(),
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
            'key_name' => $this->keyName,
            'value' => $this->value,
            'type' => $this->type,
            'group_name' => $this->groupName,
            'description' => $this->description,
            'is_encrypted' => $this->isEncrypted,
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
