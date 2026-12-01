<?php

namespace App\Modules\Admin\Presentation\ViewModels\ContentRevision;

class ContentRevisionViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $revisionable_type,
        public readonly ?int $revisionable_id,
        public readonly ?int $version_number,
        public readonly ?array $snapshot,
        public readonly ?string $change_summary,
        public readonly ?string $created_at,
        public readonly ?int $created_by,
        public readonly ?string $created_name,
        public readonly ?string $created_code
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            revisionable_type: $entity->getRevisionableType(),
            revisionable_id: $entity->getRevisionableId(),
            version_number: $entity->getVersionNumber(),
            snapshot: $entity->getSnapshot(),
            change_summary: $entity->getChangeSummary(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            created_name: $entity->getCreatedName(),
            created_code: $entity->getCreatedCode()
        );
    }
}
