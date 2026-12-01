<?php

namespace App\Modules\Admin\Presentation\ViewModels\Setting;

class SettingViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $key_name,
        public readonly ?string $value,
        public readonly ?string $type,
        public readonly ?string $group_name,
        public readonly ?string $description,
        public readonly ?int $is_encrypted,
        public readonly ?string $deleted_at,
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
            key_name: $entity->getKeyName(),
            value: $entity->getValue(),
            type: $entity->getType(),
            group_name: $entity->getGroupName(),
            description: $entity->getDescription(),
            is_encrypted: $entity->getIsEncrypted(),
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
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
