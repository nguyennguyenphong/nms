<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\TempleGallery;

use App\Modules\Admin\Application\DTOs\Shared\BaseDTO;

/** Data transfer object for TempleGallery operations. */
class TempleGalleryDTO extends BaseDTO
{
    /**
     * @param  array<int, mixed>  $photos
     * @param  array<int, mixed>  $videos
     * @param  array<int, int>|null  $removedItemIds
     */
    public function __construct(
        public readonly ?int $id,
        public readonly int $galleryCategoryId,
        public readonly string $title,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly ?string $content,
        public readonly ?string $thumbnail,
        public readonly ?string $banner,
        public readonly ?string $eventDate,
        public readonly ?string $location,
        public readonly ?string $photographer,
        public readonly string $status,
        public readonly bool $isFeatured,
        public readonly int $displayOrder,
        public readonly ?int $createdBy = null,
        public readonly ?int $updatedBy = null,
        public readonly array $photos = [],
        public readonly array $videos = [],
        public readonly ?int $version = null,
        public readonly bool $removeThumbnail = false,
        public readonly bool $removeBanner = false,
        public readonly ?array $removedItemIds = null,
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
            galleryCategoryId: (int) $data['gallery_category_id'],
            title: (string) $data['title'],
            slug: isset($data['slug']) ? (string) $data['slug'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            content: isset($data['content']) ? (string) $data['content'] : null,
            thumbnail: isset($data['thumbnail']) ? (string) $data['thumbnail'] : null,
            banner: isset($data['banner']) ? (string) $data['banner'] : null,
            eventDate: isset($data['event_date']) ? (string) $data['event_date'] : null,
            location: isset($data['location']) ? (string) $data['location'] : null,
            photographer: isset($data['photographer']) ? (string) $data['photographer'] : null,
            status: (string) ($data['status'] ?? 'published'),
            isFeatured: self::parseBool($data['is_featured'] ?? null),
            displayOrder: isset($data['display_order']) ? (int) $data['display_order'] : 1,
            createdBy: $userId,
            updatedBy: $userId,
            photos: is_array($data['photos'] ?? null) ? $data['photos'] : [],
            videos: is_array($data['videos'] ?? null) ? $data['videos'] : [],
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
            galleryCategoryId: (int) $data['gallery_category_id'],
            title: (string) $data['title'],
            slug: isset($data['slug']) ? (string) $data['slug'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            content: isset($data['content']) ? (string) $data['content'] : null,
            thumbnail: isset($data['thumbnail']) ? (string) $data['thumbnail'] : null,
            banner: isset($data['banner']) ? (string) $data['banner'] : null,
            eventDate: isset($data['event_date']) ? (string) $data['event_date'] : null,
            location: isset($data['location']) ? (string) $data['location'] : null,
            photographer: isset($data['photographer']) ? (string) $data['photographer'] : null,
            status: (string) ($data['status'] ?? 'published'),
            isFeatured: self::parseBool($data['is_featured'] ?? null),
            displayOrder: isset($data['display_order']) ? (int) $data['display_order'] : 1,
            version: (int) ($data['version'] ?? 1),
            removeThumbnail: self::parseBool($data['remove_thumbnail'] ?? null),
            removeBanner: self::parseBool($data['remove_banner'] ?? null),
            updatedBy: $userId,
            photos: is_array($data['photos'] ?? null) ? $data['photos'] : [],
            videos: is_array($data['videos'] ?? null) ? $data['videos'] : [],
            removedItemIds: is_array($data['removed_item_ids'] ?? null) ? array_map('intval', $data['removed_item_ids']) : [],
            operation: 'update',
        );
    }
}
