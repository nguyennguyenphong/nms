<?php

namespace App\Modules\Admin\Presentation\ViewModels\TempleNews;

use JsonSerializable;

class TempleNewsViewModel implements JsonSerializable
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly int $category_id,
        public readonly string $title,
        public readonly ?string $slug,
        public readonly string $summary,
        public readonly string $content,
        public readonly ?string $video_url,
        public readonly ?int $author_id,
        public readonly int $priority_level,
        public readonly int $view_count,
        public readonly int $share_count,
        public readonly int $comment_count,
        public readonly int $like_count,
        public readonly string $status,
        public readonly ?string $published_at,
        public readonly ?string $thumbnail,
        public readonly ?string $banner,
        public readonly int $version = 1,
        public readonly ?array $content_setting = null,
        public readonly ?string $deleted_at = null,
        public readonly ?string $created_at = null,
        public readonly ?string $updated_at = null,
        public readonly ?int $created_by = null,
        public readonly ?int $updated_by = null,
        public readonly ?string $created_name = null,
        public readonly ?string $created_code = null,
        public readonly ?string $updated_name = null,
        public readonly ?string $updated_code = null,
        public readonly ?string $category_name = null,
        public readonly ?string $category_code = null,
        public readonly ?string $author_name = null,
        public readonly ?string $author_code = null
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            category_id: $entity->getCategoryId(),
            title: $entity->getTitle(),
            slug: $entity->getSlug(),
            summary: $entity->getSummary(),
            content: $entity->getContent(),
            video_url: $entity->getVideoUrl(),
            author_id: $entity->getAuthorId(),
            priority_level: $entity->getPriorityLevel(),
            view_count: $entity->getViewCount(),
            share_count: $entity->getShareCount(),
            comment_count: $entity->getCommentCount(),
            like_count: $entity->getLikeCount(),
            status: $entity->getStatus(),
            published_at: $entity->getPublishedAt()?->toDateTimeString(),
            thumbnail: $entity->getThumbnail(),
            banner: $entity->getBanner(),
            version: $entity->getVersion(),
            content_setting: $entity->getContentSetting(),
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            created_code: $entity->getCreatedCode(),
            updated_name: $entity->getUpdatedName(),
            updated_code: $entity->getUpdatedCode(),
            category_name: $entity->getCategoryName(),
            category_code: $entity->getCategoryCode(),
            author_name: $entity->getAuthorName(),
            author_code: $entity->getAuthorCode()
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'category_id' => $this->category_id,
            'title' => $this->title,
            'slug' => $this->slug,
            'summary' => $this->summary,
            'content' => $this->content,
            'video_url' => $this->video_url,
            'priority_level' => $this->priority_level,
            'priority_label' => match ($this->priority_level) {
                2 => 'Nổi bật / Khẩn',
                1 => 'Tiêu chuẩn',
                default => 'Bình thường',
            },
            'priority_badge' => match ($this->priority_level) {
                2 => 'danger',
                1 => 'primary',
                default => 'secondary',
            },
            'status' => $this->status,
            'status_label' => match ($this->status) {
                'published' => 'Công khai',
                'archived' => 'Lưu trữ',
                default => 'Lưu nháp',
            },
            'status_badge' => match ($this->status) {
                'published' => 'success',
                'archived' => 'secondary',
                default => 'warning',
            },
            'view_count' => $this->view_count,
            'share_count' => $this->share_count,
            'comment_count' => $this->comment_count,
            'like_count' => $this->like_count,
            'published_at' => $this->published_at,
            'published_at_formatted' => format_datetime($this->published_at),
            'created_name' => $this->created_name ?? '-',
            'updated_name' => $this->updated_name ?? '-',
            'author_name' => $this->author_name ?? $this->created_name ?? '-',
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_at_formatted' => format_datetime($this->created_at),
            'updated_at_formatted' => format_datetime($this->updated_at),
            'category_name' => $this->category_name,
            'category_code' => $this->category_code,
            'detail_url' => $this->code ? route('admin.temple-news.detail', $this->code) : null,
            'category_url' => $this->category_code ? route('admin.temple-news-category.detail', $this->category_code) : null,
            'delete_url' => $this->code ? route('admin.temple-news.delete', $this->code) : null,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
