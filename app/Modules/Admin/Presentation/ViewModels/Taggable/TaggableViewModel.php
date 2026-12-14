<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\Taggable;

use App\Modules\Admin\Domain\Entities\Taggable as TaggableEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class TaggableViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly int $tagId,
        public readonly string $taggableType,
        public readonly int $taggableId,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
    ) {}

    public static function fromEntity(TaggableEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            tagId: $entity->getTagId(),
            taggableType: $entity->getTaggableType(),
            taggableId: $entity->getTaggableId(),
            deletedAt: $entity->getDeletedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $entity->getUpdatedAt()?->toDateTimeString() ?? '',
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'tag_id' => $this->tagId,
            'taggable_type' => $this->taggableType,
            'taggable_id' => $this->taggableId,
            'deleted_at' => self::formatNullableDatetime($this->deletedAt),
            'created_at' => self::formatNullableDatetime($this->createdAt),
            'updated_at' => self::formatNullableDatetime($this->updatedAt),
        ];
    }
}
