<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\TempleGalleryCategory;

use App\Modules\Admin\Application\DTOs\Shared\BaseDTO;

/** Data transfer object for TempleGalleryCategory operations. */
class TempleGalleryCategoryDTO extends BaseDTO
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?int $parentId,
        public readonly string $galleryCategoryName,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly ?string $coverImage,
        public readonly int $displayOrder,
        public readonly bool $isActive,
        public readonly ?int $createdBy = null,
        public readonly ?int $updatedBy = null,
        public readonly bool $removeCoverImage = false,
        public readonly ?int $version = null,
        private readonly string $operation = 'create',
    ) {}

    /**
     * Build the DTO for the create workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forCreate(array $data, ?int $userId = null): self
    {
        return new self(
            id: null,
            parentId: self::parsePositiveInt($data['parent_id'] ?? null),
            galleryCategoryName: (string) $data['gallery_category_name'],
            slug: isset($data['slug']) ? (string) $data['slug'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            coverImage: isset($data['cover_image']) ? (string) $data['cover_image'] : null,
            displayOrder: isset($data['display_order']) ? (int) $data['display_order'] : 1,
            isActive: self::parseBool($data['is_active'] ?? null, true),
            createdBy: $userId,
            updatedBy: $userId,
            operation: 'create',
        );
    }

    /**
     * Build the DTO for the update workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forUpdate(int $id, array $data, ?int $userId = null): self
    {
        return new self(
            id: $id,
            parentId: self::parsePositiveInt($data['parent_id'] ?? null),
            galleryCategoryName: (string) $data['gallery_category_name'],
            slug: isset($data['slug']) ? (string) $data['slug'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            coverImage: isset($data['cover_image']) ? (string) $data['cover_image'] : null,
            removeCoverImage: self::parseBool($data['remove_cover_image'] ?? null),
            displayOrder: isset($data['display_order']) ? (int) $data['display_order'] : 1,
            isActive: self::parseBool($data['is_active'] ?? null, true),
            version: (int) ($data['version'] ?? 1),
            updatedBy: $userId,
            operation: 'update',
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
            'gallery_category_name' => $this->galleryCategoryName,
            'slug' => $this->slug,
            'description' => $this->description,
            'cover_image' => $this->coverImage,
            'display_order' => $this->displayOrder,
            'is_active' => $this->isActive,
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
        ];
    }
}
