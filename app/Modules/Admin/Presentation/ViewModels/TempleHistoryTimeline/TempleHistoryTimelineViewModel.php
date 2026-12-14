<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleHistoryTimeline;

use App\Modules\Admin\Domain\Entities\TempleHistoryTimeline as TempleHistoryTimelineEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class TempleHistoryTimelineViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly int $historyYear,
        public readonly string $historyTimelineName,
        public readonly string $description,
        public readonly bool $isActive,
        public readonly int $displayOrder,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(TempleHistoryTimelineEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            historyYear: $entity->getHistoryYear(),
            historyTimelineName: $entity->getHistoryTimelineName(),
            description: $entity->getDescription(),
            isActive: $entity->getIsActive(),
            displayOrder: $entity->getDisplayOrder(),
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
            'history_year' => $this->historyYear,
            'history_timeline_name' => $this->historyTimelineName,
            'description' => $this->description,
            'is_active' => $this->isActive,
            'display_order' => $this->displayOrder,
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
