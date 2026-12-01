<?php

namespace App\Modules\Admin\Application\DTOs\ContentSetting;

/** Data transfer object for ContentSetting operations. */
class ContentSettingDTO
{
    public function __construct(
        public readonly string $content_type,
        public readonly int $content_id,
        public readonly string $status,
        public readonly int $sort_order,
        public readonly bool $is_public,
        public readonly bool $is_featured,
        public readonly bool $is_breaking,
        public readonly bool $is_repeated,
        public readonly bool $allow_comment,
        public readonly bool $allow_share,
        public readonly bool $allow_download,
        public readonly bool $allow_print,
        public readonly string $notification_method,
        public readonly string $slug,
        public readonly ?string $meta_title,
        public readonly ?string $meta_description,
        public readonly ?string $meta_keywords,
        public readonly ?string $og_image,
        public readonly ?string $canonical_url,
        public readonly ?int $updated_by,
        public readonly ?int $created_by = null,
        public readonly ?int $id = null,
        private readonly string $operation = 'create'
    ) {}

    /** Build the DTO for the create workflow. */
    public static function forCreate(array $data, ?int $userId): self
    {
        return new self(
            content_type: (string) $data['content_type'],
            content_id: (int) $data['content_id'],
            status: (string) ($data['status'] ?? 'draft'),
            sort_order: isset($data['sort_order']) ? (int) $data['sort_order'] : 1,
            is_public: isset($data['is_public']) ? (bool) $data['is_public'] : false,
            is_featured: isset($data['is_featured']) ? (bool) $data['is_featured'] : false,
            is_breaking: isset($data['is_breaking']) ? (bool) $data['is_breaking'] : false,
            is_repeated: isset($data['is_repeated']) ? (bool) $data['is_repeated'] : false,
            allow_comment: isset($data['allow_comment']) ? (bool) $data['allow_comment'] : true,
            allow_share: isset($data['allow_share']) ? (bool) $data['allow_share'] : true,
            allow_download: isset($data['allow_download']) ? (bool) $data['allow_download'] : false,
            allow_print: isset($data['allow_print']) ? (bool) $data['allow_print'] : false,
            notification_method: $data['notification_method'] ?? 'none',
            slug: (string) $data['slug'],
            meta_title: $data['meta_title'] ?? null,
            meta_description: $data['meta_description'] ?? null,
            meta_keywords: $data['meta_keywords'] ?? null,
            og_image: $data['og_image'] ?? null,
            canonical_url: $data['canonical_url'] ?? null,
            created_by: $userId,
            updated_by: $userId, operation: 'create');
    }

    /** Build the DTO for the update workflow. */
    public static function forUpdate(array $data, int $id, string $slug, ?int $userId): self
    {
        return new self(
            id: $id,
            slug: $slug,
            content_type: (string) $data['content_type'],
            content_id: (int) $data['content_id'],
            status: (string) $data['status'],
            sort_order: (int) $data['sort_order'],
            is_public: (bool) $data['is_public'],
            is_featured: (bool) $data['is_featured'],
            is_breaking: (bool) $data['is_breaking'],
            is_repeated: (bool) $data['is_repeated'],
            allow_comment: (bool) $data['allow_comment'],
            allow_share: (bool) $data['allow_share'],
            allow_download: (bool) $data['allow_download'],
            allow_print: (bool) $data['allow_print'],
            notification_method: (string) $data['notification_method'],
            meta_title: $data['meta_title'] ?? null,
            meta_description: $data['meta_description'] ?? null,
            meta_keywords: $data['meta_keywords'] ?? null,
            og_image: $data['og_image'] ?? null,
            canonical_url: $data['canonical_url'] ?? null,
            updated_by: $userId, operation: 'update');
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
            'content_type' => $this->content_type,
            'content_id' => $this->content_id,
            'status' => $this->status,
            'sort_order' => $this->sort_order,
            'is_public' => $this->is_public,
            'is_featured' => $this->is_featured,
            'is_breaking' => $this->is_breaking,
            'is_repeated' => $this->is_repeated,
            'allow_comment' => $this->allow_comment,
            'allow_share' => $this->allow_share,
            'allow_download' => $this->allow_download,
            'allow_print' => $this->allow_print,
            'notification_method' => $this->notification_method,
            'slug' => $this->slug,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'meta_keywords' => $this->meta_keywords,
            'og_image' => $this->og_image,
            'canonical_url' => $this->canonical_url,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ];
    }

    private function toUpdateArray(): array
    {
        return [
            'slug' => $this->slug,
            'content_type' => $this->content_type,
            'content_id' => $this->content_id,
            'status' => $this->status,
            'sort_order' => $this->sort_order,
            'is_public' => $this->is_public,
            'is_featured' => $this->is_featured,
            'is_breaking' => $this->is_breaking,
            'is_repeated' => $this->is_repeated,
            'allow_comment' => $this->allow_comment,
            'allow_share' => $this->allow_share,
            'allow_download' => $this->allow_download,
            'allow_print' => $this->allow_print,
            'notification_method' => $this->notification_method,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'meta_keywords' => $this->meta_keywords,
            'og_image' => $this->og_image,
            'canonical_url' => $this->canonical_url,
            'updated_by' => $this->updated_by,
        ];
    }
}
