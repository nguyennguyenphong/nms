<?php

namespace App\Modules\Admin\Application\DTOs\TempleGalleryCategory;

/** Data transfer object for TempleGalleryCategory operations. */
class TempleGalleryCategoryDTO
{
    public function __construct(
        public readonly ?string $code,
        public readonly ?int $parent_id,
        public readonly string $gallery_category_name,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly ?string $cover_image,
        public readonly int $display_order,
        public readonly int $is_active,
        public readonly ?int $created_by = null,
        public readonly ?int $updated_by = null,
        public readonly ?int $remove_cover_image = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create'
    ) {}

    /** Build the DTO for the create workflow. */
    public static function forCreate(array $data, ?int $userId = null): self
    {
        return new self(
            code: $data['code'] ?? null,
            parent_id: ! empty($data['parent_id']) ? (int) $data['parent_id'] : null,
            gallery_category_name: $data['gallery_category_name'],
            slug: $data['slug'] ?? null,
            description: $data['description'] ?? null,
            cover_image: $data['cover_image'] ?? null,
            display_order: isset($data['display_order']) ? (int) $data['display_order'] : 1,
            is_active: isset($data['is_active']) ? (int) $data['is_active'] : 1,
            created_by: $userId,
            updated_by: $userId, operation: 'create');
    }

    /** Build the DTO for the update workflow. */
    public static function forUpdate(string $code, array $data, ?int $userId = null): self
    {
        return new self(
            code: $code,
            parent_id: ! empty($data['parent_id']) ? (int) $data['parent_id'] : null,
            gallery_category_name: $data['gallery_category_name'],
            slug: $data['slug'] ?? null,
            description: $data['description'] ?? null,
            cover_image: $data['cover_image'] ?? null,
            remove_cover_image: ! empty($data['remove_cover_image']) ? 1 : 0,
            display_order: isset($data['display_order']) ? (int) $data['display_order'] : 1,
            is_active: isset($data['is_active']) ? (int) $data['is_active'] : 1,
            version: (int) ($data['version'] ?? 1),
            updated_by: $userId, operation: 'update');
    }

    public function toArray(): array
    {
        return [
            'code' => $this->code,
            'parent_id' => $this->parent_id,
            'gallery_category_name' => $this->gallery_category_name,
            'slug' => $this->slug,
            'description' => $this->description,
            'cover_image' => $this->cover_image,
            'display_order' => $this->display_order,
            'is_active' => $this->is_active,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ];
    }
}
