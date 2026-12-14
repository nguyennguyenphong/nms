<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\TempleNews;

use App\Modules\Admin\Application\DTOs\Shared\BaseDTO;

/** Data transfer object for TempleNews operations. */
class TempleNewsDTO extends BaseDTO
{
    /**
     * @param  array<string, mixed>|null  $contentSetting
     */
    public function __construct(
        public readonly int $categoryId,
        public readonly string $title,
        public readonly ?string $slug,
        public readonly string $summary,
        public readonly string $content,
        public readonly ?string $videoUrl,
        public readonly ?int $authorId,
        public readonly int $priorityLevel,
        public readonly string $status,
        public readonly ?string $publishedAt,
        public readonly ?string $thumbnail,
        public readonly ?string $banner,
        public readonly ?int $createdBy = null,
        public readonly ?int $updatedBy = null,
        public readonly ?array $contentSetting = null,
        public readonly ?int $id = null,
        public readonly ?bool $removeThumbnail = null,
        public readonly ?bool $removeBanner = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create'
    ) {}

    /**
     * Build the DTO for the create workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forCreate(array $data, ?int $userId): self
    {
        return new self(
            categoryId: (int) $data['category_id'],
            title: (string) $data['title'],
            slug: self::normalizeNullableString($data['slug'] ?? null),
            summary: (string) ($data['summary'] ?? ''),
            content: (string) ($data['content'] ?? ''),
            videoUrl: self::normalizeNullableString($data['video_url'] ?? null),
            authorId: self::parsePositiveInt($data['author_id'] ?? null) ?? $userId,
            priorityLevel: isset($data['priority_level']) ? (int) $data['priority_level'] : 1,
            status: (string) ($data['status'] ?? 'draft'),
            publishedAt: self::normalizeNullableString($data['published_at'] ?? null),
            thumbnail: isset($data['thumbnail']) && is_string($data['thumbnail']) ? $data['thumbnail'] : null,
            banner: isset($data['banner']) && is_string($data['banner']) ? $data['banner'] : null,
            createdBy: $userId,
            updatedBy: $userId,
            contentSetting: $data['content_setting'] ?? null,
            id: null,
            operation: 'create',
        );
    }

    /**
     * Build the DTO for the update workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forUpdate(array $data, int $id, ?int $userId): self
    {
        return new self(
            id: $id,
            categoryId: (int) $data['category_id'],
            title: (string) $data['title'],
            slug: self::normalizeNullableString($data['slug'] ?? null),
            summary: (string) ($data['summary'] ?? ''),
            content: (string) ($data['content'] ?? ''),
            videoUrl: self::normalizeNullableString($data['video_url'] ?? null),
            authorId: self::parsePositiveInt($data['author_id'] ?? null),
            priorityLevel: isset($data['priority_level']) ? (int) $data['priority_level'] : 1,
            status: (string) ($data['status'] ?? 'draft'),
            publishedAt: self::normalizeNullableString($data['published_at'] ?? null),
            thumbnail: array_key_exists('thumbnail', $data) && is_string($data['thumbnail']) ? $data['thumbnail'] : null,
            banner: array_key_exists('banner', $data) && is_string($data['banner']) ? $data['banner'] : null,
            removeThumbnail: self::parseBool($data['remove_thumbnail'] ?? null),
            removeBanner: self::parseBool($data['remove_banner'] ?? null),
            version: isset($data['version']) ? (int) $data['version'] : 1,
            updatedBy: $userId,
            contentSetting: $data['content_setting'] ?? null,
            operation: 'update',
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return match ($this->operation) {
            'create' => $this->toCreateArray(),
            'update' => $this->toUpdateArray(),
            default => $this->toCreateArray(),
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function toCreateArray(): array
    {
        return [
            'id' => $this->id,
            'category_id' => $this->categoryId,
            'title' => $this->title,
            'slug' => $this->slug,
            'summary' => $this->summary,
            'content' => $this->content,
            'video_url' => $this->videoUrl,
            'author_id' => $this->authorId,
            'priority_level' => $this->priorityLevel,
            'status' => $this->status,
            'published_at' => $this->publishedAt,
            'thumbnail' => $this->thumbnail,
            'banner' => $this->banner,
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'content_setting' => $this->contentSetting,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function toUpdateArray(): array
    {
        return [
            'id' => $this->id,
            'category_id' => $this->categoryId,
            'title' => $this->title,
            'slug' => $this->slug,
            'summary' => $this->summary,
            'content' => $this->content,
            'video_url' => $this->videoUrl,
            'author_id' => $this->authorId,
            'priority_level' => $this->priorityLevel,
            'status' => $this->status,
            'published_at' => $this->publishedAt,
            'thumbnail' => $this->thumbnail,
            'banner' => $this->banner,
            'remove_thumbnail' => $this->removeThumbnail,
            'remove_banner' => $this->removeBanner,
            'version' => $this->version,
            'updated_by' => $this->updatedBy,
            'content_setting' => $this->contentSetting,
        ];
    }
}
