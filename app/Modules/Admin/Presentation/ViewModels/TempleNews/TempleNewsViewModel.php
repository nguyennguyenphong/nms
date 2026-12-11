<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleNews;

use App\Modules\Admin\Domain\Entities\TempleNews as TempleNewsEntity;
use App\Modules\Admin\Domain\Enums\NewsPriority;
use App\Modules\Admin\Domain\Enums\PublicationStatus;
use JsonSerializable;

class TempleNewsViewModel implements JsonSerializable
{
    public function __construct(
        public readonly int $id,
        public readonly int $categoryId,
        public readonly string $title,
        public readonly string $slug,
        public readonly string $summary,
        public readonly string $content,
        public readonly ?string $videoUrl,
        public readonly ?int $authorId,
        public readonly int $priorityLevel,
        public readonly int $viewCount,
        public readonly int $shareCount,
        public readonly int $commentCount,
        public readonly int $likeCount,
        public readonly string $status,
        public readonly ?string $publishedAt,
        public readonly ?string $thumbnail,
        public readonly ?string $banner,
        /** @var array<string, mixed>|null */
        public readonly ?array $contentSetting = null,
        public readonly int $version = 1,
        public readonly string $createdAt = '',
        public readonly string $updatedAt = '',
        public readonly ?string $createdBy = null,
        public readonly ?string $updatedBy = null,
        public readonly ?string $categoryName = null,
        public readonly ?string $authorName = null,
    ) {}

    public static function fromEntity(
        TempleNewsEntity $entity,
        ?string $createdBy = null,
        ?string $updatedBy = null,
        ?string $categoryName = null,
        ?string $authorName = null,
    ): self {
        $audit = $entity->getAudit();

        return new self(
            id: $entity->getId(),
            categoryId: $entity->getCategoryId(),
            title: $entity->getTitle(),
            slug: $entity->getSlug(),
            summary: $entity->getSummary(),
            content: $entity->getContent(),
            videoUrl: $entity->getVideoUrl(),
            authorId: $entity->getAuthorId(),
            priorityLevel: $entity->getPriorityLevel(),
            viewCount: $entity->getViewCount(),
            shareCount: $entity->getShareCount(),
            commentCount: $entity->getCommentCount(),
            likeCount: $entity->getLikeCount(),
            status: $entity->getStatus(),
            publishedAt: $entity->getPublishedAt()?->format('Y-m-d H:i:s'),
            thumbnail: $entity->getThumbnail(),
            banner: $entity->getBanner(),
            contentSetting: $entity->getContentSetting(),
            version: $entity->getVersion(),
            createdAt: $audit->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $audit->getUpdatedAt()?->toDateTimeString() ?? '',
            createdBy: $createdBy,
            updatedBy: $updatedBy,
            categoryName: $categoryName ?? $entity->getCategoryName(),
            authorName: $authorName ?? $entity->getAuthorName(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $statusEnum = PublicationStatus::tryFrom($this->status);
        $priorityEnum = NewsPriority::tryFrom($this->priorityLevel);

        return [
            'id' => $this->id,
            'category_id' => $this->categoryId,
            'category_name' => $this->categoryName,
            'title' => $this->title,
            'slug' => $this->slug,
            'summary' => $this->summary,
            'content' => $this->content,
            'video_url' => $this->videoUrl,
            'author_id' => $this->authorId,
            'author_name' => $this->authorName ?? $this->createdBy,
            'priority_level' => $this->priorityLevel,
            'priority_label' => $priorityEnum?->label() ?? 'Bình thường',
            'priority_badge' => $priorityEnum?->badge() ?? 'primary',
            'view_count' => $this->viewCount,
            'share_count' => $this->shareCount,
            'comment_count' => $this->commentCount,
            'like_count' => $this->likeCount,
            'status' => $this->status,
            'status_label' => $statusEnum?->label() ?? $this->status,
            'status_badge' => $statusEnum?->badge() ?? 'secondary',
            'published_at' => $this->publishedAt !== null ? formatDatetime($this->publishedAt) : null,
            'published_at_raw' => $this->publishedAt,
            'thumbnail' => $this->thumbnail,
            'banner' => $this->banner,
            'content_setting' => $this->contentSetting,
            'version' => $this->version,
            'created_at' => $this->createdAt !== '' ? formatDatetime($this->createdAt) : null,
            'updated_at' => $this->updatedAt !== '' ? formatDatetime($this->updatedAt) : null,
            'creator_name' => $this->createdBy,
            'updater_name' => $this->updatedBy,
            'category_url' => $this->categoryId ? route('admin.temple-news-category.detail', $this->categoryId) : null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
