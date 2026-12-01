<?php

namespace App\Modules\Admin\Presentation\ViewModels\TempleHistoryTimeline;

class TempleHistoryTimelineViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly ?int $history_year,
        public readonly ?string $history_timeline_name,
        public readonly ?string $description,
        public readonly ?int $is_active,
        public readonly ?int $display_order,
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
            history_year: $entity->getHistoryYear(),
            history_timeline_name: $entity->getHistoryTimelineName(),
            description: $entity->getDescription(),
            is_active: $entity->getIsActive(),
            display_order: $entity->getDisplayOrder(),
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
