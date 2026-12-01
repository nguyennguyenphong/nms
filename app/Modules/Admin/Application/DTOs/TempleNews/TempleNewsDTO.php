<?php

namespace App\Modules\Admin\Application\DTOs\TempleNews;

/** Data transfer object for TempleNews operations. */
class TempleNewsDTO
{
    public function __construct(
        public readonly int $category_id,
        public readonly string $title,
        public readonly ?string $slug,
        public readonly string $summary,
        public readonly string $content,
        public readonly ?string $video_url,
        public readonly ?int $author_id,
        public readonly int $priority_level,
        public readonly string $status,
        public readonly ?string $published_at,
        public readonly ?string $thumbnail,
        public readonly ?string $banner,
        public readonly ?int $created_by = null,
        public readonly ?int $updated_by = null,
        public readonly ?array $content_setting = null,
        public readonly ?string $code = null,
        public readonly ?bool $remove_thumbnail = null,
        public readonly ?bool $remove_banner = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create'
    ) {}

    /** Build the DTO for the create workflow. */
    public static function forCreate(array $data, ?int $userId): self
    {
        return new self(
            category_id: (int) $data['category_id'],
            title: (string) $data['title'],
            slug: isset($data['slug']) && trim((string) $data['slug']) !== '' ? (string) $data['slug'] : null,
            summary: (string) ($data['summary'] ?? ''),
            content: (string) ($data['content'] ?? ''),
            video_url: isset($data['video_url']) && trim((string) $data['video_url']) !== '' ? (string) $data['video_url'] : null,
            author_id: ! empty($data['author_id']) ? (int) $data['author_id'] : $userId,
            priority_level: isset($data['priority_level']) ? (int) $data['priority_level'] : 1,
            status: $data['status'] ?? 'draft',
            published_at: ! empty($data['published_at']) ? (string) $data['published_at'] : null,
            thumbnail: isset($data['thumbnail']) && is_string($data['thumbnail']) ? (string) $data['thumbnail'] : null,
            banner: isset($data['banner']) && is_string($data['banner']) ? (string) $data['banner'] : null,
            created_by: $userId,
            updated_by: $userId,
            content_setting: $data['content_setting'] ?? null,
            code: ! empty($data['code']) ? (string) $data['code'] : null, operation: 'create');
    }

    /** Build the DTO for the update workflow. */
    public static function forUpdate(array $data, string $code, ?int $userId): self
    {
        return new self(
            code: $code,
            category_id: (int) $data['category_id'],
            title: (string) $data['title'],
            slug: isset($data['slug']) && trim((string) $data['slug']) !== '' ? (string) $data['slug'] : null,
            summary: (string) ($data['summary'] ?? ''),
            content: (string) ($data['content'] ?? ''),
            video_url: isset($data['video_url']) && trim((string) $data['video_url']) !== '' ? (string) $data['video_url'] : null,
            author_id: ! empty($data['author_id']) ? (int) $data['author_id'] : null,
            priority_level: isset($data['priority_level']) ? (int) $data['priority_level'] : 1,
            status: $data['status'] ?? 'draft',
            published_at: ! empty($data['published_at']) ? (string) $data['published_at'] : null,
            thumbnail: array_key_exists('thumbnail', $data) && is_string($data['thumbnail']) ? $data['thumbnail'] : null,
            banner: array_key_exists('banner', $data) && is_string($data['banner']) ? $data['banner'] : null,
            remove_thumbnail: ! empty($data['remove_thumbnail']) && ((int) $data['remove_thumbnail'] === 1 || $data['remove_thumbnail'] === true),
            remove_banner: ! empty($data['remove_banner']) && ((int) $data['remove_banner'] === 1 || $data['remove_banner'] === true),
            version: isset($data['version']) ? (int) $data['version'] : 1,
            updated_by: $userId,
            content_setting: $data['content_setting'] ?? null, operation: 'update');
    }

    public function toArray(): array
    {
        return match ($this->operation) {
            'create' => $this->toCreateArray(),
            'update' => $this->toUpdateArray(),
            default => $this->toCreateArray(),
        };
    }

    private function toCreateArray(): array
    {
        return [
            'code' => $this->code,
            'category_id' => $this->category_id,
            'title' => $this->title,
            'slug' => $this->slug,
            'summary' => $this->summary,
            'content' => $this->content,
            'video_url' => $this->video_url,
            'author_id' => $this->author_id,
            'priority_level' => $this->priority_level,
            'status' => $this->status,
            'published_at' => $this->published_at,
            'thumbnail' => $this->thumbnail,
            'banner' => $this->banner,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'content_setting' => $this->content_setting,
        ];
    }

    private function toUpdateArray(): array
    {
        return [
            'code' => $this->code,
            'category_id' => $this->category_id,
            'title' => $this->title,
            'slug' => $this->slug,
            'summary' => $this->summary,
            'content' => $this->content,
            'video_url' => $this->video_url,
            'author_id' => $this->author_id,
            'priority_level' => $this->priority_level,
            'status' => $this->status,
            'published_at' => $this->published_at,
            'thumbnail' => $this->thumbnail,
            'banner' => $this->banner,
            'remove_thumbnail' => $this->remove_thumbnail,
            'remove_banner' => $this->remove_banner,
            'version' => $this->version,
            'updated_by' => $this->updated_by,
            'content_setting' => $this->content_setting,
        ];
    }
}
