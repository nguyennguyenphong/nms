<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\ContentRevision;

use App\Modules\Admin\Domain\Entities\ContentRevision as ContentRevisionEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class ContentRevisionViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $revisionableType,
        public readonly int $revisionableId,
        public readonly int $versionNumber,
        public readonly array $snapshot,
        public readonly ?string $changeSummary,
        public readonly string $createdAt,
        public readonly ?int $createdBy,
        public readonly ?string $createdName,
    ) {}

    public static function fromEntity(ContentRevisionEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            revisionableType: $entity->getRevisionableType(),
            revisionableId: $entity->getRevisionableId(),
            versionNumber: $entity->getVersionNumber(),
            snapshot: $entity->getSnapshot(),
            changeSummary: $entity->getChangeSummary(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
            createdBy: $entity->getCreatedBy(),
            createdName: $entity->getCreatedName(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'revisionable_type' => $this->revisionableType,
            'revisionable_id' => $this->revisionableId,
            'version_number' => $this->versionNumber,
            'snapshot' => $this->snapshot,
            'change_summary' => $this->changeSummary,
            'created_at' => $this->createdAt,
            'created_by' => $this->createdBy,
            'created_name' => $this->createdName,
        ];
    }
}
