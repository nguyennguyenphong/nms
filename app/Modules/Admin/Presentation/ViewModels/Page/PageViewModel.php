<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\Page;

use App\Modules\Admin\Domain\Entities\Page as PageEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class PageViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $slug,
        public readonly string $content,
        public readonly ?string $metaTitle,
        public readonly ?string $metaDescription,
        public readonly bool $isActive,
        public readonly bool $isSystem,
        public readonly ?string $version,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(PageEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            title: $entity->getTitle(),
            slug: $entity->getSlug(),
            content: $entity->getContent(),
            metaTitle: $entity->getMetaTitle(),
            metaDescription: $entity->getMetaDescription(),
            isActive: $entity->getIsActive(),
            isSystem: $entity->getIsSystem(),
            version: $entity->getVersion(),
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
            'title' => $this->title,
            'slug' => $this->slug,
            'content' => $this->content,
            'meta_title' => $this->metaTitle,
            'meta_description' => $this->metaDescription,
            'is_active' => $this->isActive,
            'is_system' => $this->isSystem,
            'version' => $this->version,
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
