<?php

namespace App\Modules\Admin\Presentation\ViewModels\TempleMenu;

class TempleMenuViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly array $title_translations,
        public readonly ?string $slug,
        public readonly ?string $link,
        public readonly ?string $icon,
        public readonly ?string $tar,
        public readonly ?int $parent_id,
        public readonly int $display_order,
        public readonly int $depth,
        public readonly string $guard_name,
        public readonly string $visibility,
        public readonly string $type,
        public readonly ?int $reference_id,
        public readonly bool $is_active,
        public readonly bool $is_system,
        public readonly ?string $deleted_at,
        public readonly string $created_at,
        public readonly string $updated_at,
        public readonly ?int $created_by,
        public readonly ?int $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $updated_name,
    ) {}

    public static function fromEntity($entity): self
    {
        $titleTranslations = $entity->getTitle();

        return new self(
            id: $entity->getId(),
            title: (string) ($titleTranslations['vi'] ?? array_values($titleTranslations)[0] ?? ''),
            title_translations: $titleTranslations,
            slug: $entity->getSlug(),
            link: $entity->getLink(),
            icon: $entity->getIcon(),
            tar: $entity->getTarget(),
            parent_id: $entity->getParentId(),
            display_order: $entity->getDisplayOrder(),
            depth: $entity->getDepth(),
            guard_name: $entity->getGuardName(),
            visibility: $entity->getVisibility(),
            type: $entity->getType(),
            reference_id: $entity->getReferenceId(),
            is_active: $entity->getIsActive(),
            is_system: $entity->getIsSystem(),
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            updated_name: $entity->getUpdatedName(),
        );
    }
}
