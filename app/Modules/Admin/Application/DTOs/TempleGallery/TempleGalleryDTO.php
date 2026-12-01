<?php

namespace App\Modules\Admin\Application\DTOs\TempleGallery;

/** Data transfer object for TempleGallery operations. */
class TempleGalleryDTO
{
    public function __construct(
        public readonly ?string $code,
        public readonly int $gallery_category_id,
        public readonly string $title,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly ?string $content,
        public readonly ?string $thumbnail,
        public readonly ?string $banner,
        public readonly ?string $event_date,
        public readonly ?string $location,
        public readonly ?string $photographer,
        public readonly string $status,
        public readonly int $is_featured,
        public readonly int $display_order,
        public readonly ?int $created_by = null,
        public readonly ?int $updated_by = null,
        public readonly array $photos = [],
        public readonly array $videos = [],
        public readonly ?int $version = null,
        public readonly ?int $remove_thumbnail = null,
        public readonly ?int $remove_banner = null,
        public readonly ?array $removed_item_ids = null,
        private readonly string $operation = 'create'
    ) {}

    /** Build the DTO for the create workflow. */
    public static function forCreate(array $data, ?int $userId = null): self
    {
        return new self(
            code: $data['code'] ?? null,
            gallery_category_id: (int) $data['gallery_category_id'],
            title: $data['title'],
            slug: $data['slug'] ?? null,
            description: $data['description'] ?? null,
            content: $data['content'] ?? null,
            thumbnail: $data['thumbnail'] ?? null,
            banner: $data['banner'] ?? null,
            event_date: $data['event_date'] ?? null,
            location: $data['location'] ?? null,
            photographer: $data['photographer'] ?? null,
            status: $data['status'] ?? 'published',
            is_featured: ! empty($data['is_featured']) ? 1 : 0,
            display_order: isset($data['display_order']) ? (int) $data['display_order'] : 1,
            created_by: $userId,
            updated_by: $userId,
            photos: is_array($data['photos'] ?? null) ? $data['photos'] : [],
            videos: is_array($data['videos'] ?? null) ? $data['videos'] : [], operation: 'create');
    }

    /** Build the DTO for the update workflow. */
    public static function forUpdate(string $code, array $data, ?int $userId = null): self
    {
        return new self(
            code: $code,
            gallery_category_id: (int) $data['gallery_category_id'],
            title: $data['title'],
            slug: $data['slug'] ?? null,
            description: $data['description'] ?? null,
            content: $data['content'] ?? null,
            thumbnail: $data['thumbnail'] ?? null,
            banner: $data['banner'] ?? null,
            event_date: $data['event_date'] ?? null,
            location: $data['location'] ?? null,
            photographer: $data['photographer'] ?? null,
            status: $data['status'] ?? 'published',
            is_featured: ! empty($data['is_featured']) ? 1 : 0,
            display_order: isset($data['display_order']) ? (int) $data['display_order'] : 1,
            version: (int) ($data['version'] ?? 1),
            remove_thumbnail: ! empty($data['remove_thumbnail']) ? 1 : 0,
            remove_banner: ! empty($data['remove_banner']) ? 1 : 0,
            updated_by: $userId,
            photos: is_array($data['photos'] ?? null) ? $data['photos'] : [],
            videos: is_array($data['videos'] ?? null) ? $data['videos'] : [],
            removed_item_ids: is_array($data['removed_item_ids'] ?? null) ? array_map('intval', $data['removed_item_ids']) : [], operation: 'update');
    }
}
