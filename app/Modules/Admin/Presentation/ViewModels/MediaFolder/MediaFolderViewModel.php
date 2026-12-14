<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\MediaFolder;

use App\Modules\Admin\Domain\Entities\MediaFolder as MediaFolderEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class MediaFolderViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly ?int $parentId,
        public readonly string $name,
        public readonly ?string $slug,
        public readonly string $path,
        public readonly ?string $description,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(MediaFolderEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            parentId: $entity->getParentId(),
            name: $entity->getName(),
            slug: $entity->getSlug(),
            path: $entity->getPath(),
            description: $entity->getDescription(),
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
            'parent_id' => $this->parentId,
            'name' => $this->name,
            'slug' => $this->slug,
            'path' => $this->path,
            'description' => $this->description,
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
