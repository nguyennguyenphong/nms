<?php

namespace App\Modules\Admin\Presentation\ViewModels\RoleUser;

class RoleUserViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?int $user_id,
        public readonly ?int $role_id,
        public readonly ?string $assigned_at,
        public readonly ?int $assigned_by,
        public readonly ?string $revoked_at,
        public readonly ?int $revoked_by,
        public readonly ?int $is_active,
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
            user_id: $entity->getUserId(),
            role_id: $entity->getRoleId(),
            assigned_at: $entity->getAssignedAt()?->toDateTimeString(),
            assigned_by: $entity->getAssignedBy(),
            revoked_at: $entity->getRevokedAt()?->toDateTimeString(),
            revoked_by: $entity->getRevokedBy(),
            is_active: $entity->getIsActive(),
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
