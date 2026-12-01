<?php

namespace App\Modules\Admin\Presentation\ViewModels\Page;

class PageViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly ?string $title,
        public readonly ?string $slug,
        public readonly ?string $content,
        public readonly ?string $meta_title,
        public readonly ?string $meta_description,
        public readonly ?int $is_active,
        public readonly ?int $is_system,
        public readonly ?string $version,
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
            code: $entity->getCode(),
            title: $entity->getTitle(),
            slug: $entity->getSlug(),
            content: $entity->getContent(),
            meta_title: $entity->getMetaTitle(),
            meta_description: $entity->getMetaDescription(),
            is_active: $entity->getIsActive(),
            is_system: $entity->getIsSystem(),
            version: $entity->getVersion(),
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
