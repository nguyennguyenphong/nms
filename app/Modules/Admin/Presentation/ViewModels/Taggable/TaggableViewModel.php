<?php

namespace App\Modules\Admin\Presentation\ViewModels\Taggable;

class TaggableViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?int $tag_id,
        public readonly ?string $taggable_type,
        public readonly ?int $taggable_id,
        public readonly ?string $deleted_at,
        public readonly ?string $created_at,
        public readonly ?string $updated_at
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            tag_id: $entity->getTagId(),
            taggable_type: $entity->getTaggableType(),
            taggable_id: $entity->getTaggableId(),
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString()
        );
    }
}
