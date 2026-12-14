<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\Entities\Concerns\HasVersion;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a temple news item.
 */
class TempleNews extends BaseEntity
{
    use HasAuditMetadata;
    use HasVersion;

    private function __construct(
        int $id,
        private int $categoryId,
        private string $title,
        private string $slug,
        private string $summary,
        private string $content,
        private ?string $videoUrl = null,
        private ?int $authorId = null,
        private int $priorityLevel = 1,
        private int $viewCount = 0,
        private int $shareCount = 0,
        private int $commentCount = 0,
        private int $likeCount = 0,
        private string $status = 'draft',
        private ?Carbon $publishedAt = null,
        private ?string $thumbnail = null,
        private ?string $banner = null,
        /** @var array<string, mixed>|null */
        private ?array $contentSetting = null,
        int $version = 1,
        AuditMetadata $audit = new AuditMetadata,
        private ?string $categoryName = null,
        private ?string $authorName = null,
        private ?string $createdName = null,
        private ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->version = $version;
        $this->audit = $audit;

        $this->validate();
    }

    /**
     * Create a new domain entity instance before persistence.
     *
     * @param  array<string, mixed>  $options
     */
    public static function create(
        int $categoryId,
        string $title,
        string $summary,
        string $content,
        array $options = [],
    ): self {
        return new self(
            id: 0,
            categoryId: $categoryId,
            title: trim($title),
            slug: trim((string) ($options['slug'] ?? '')),
            summary: trim($summary),
            content: $content,
            videoUrl: self::normalizeNullableString($options['video_url'] ?? null),
            authorId: self::parseNullableInt($options['author_id'] ?? null),
            priorityLevel: (int) ($options['priority_level'] ?? 1),
            viewCount: 0,
            shareCount: 0,
            commentCount: 0,
            likeCount: 0,
            status: (string) ($options['status'] ?? 'draft'),
            publishedAt: self::parseNullableCarbon($options['published_at'] ?? null),
            thumbnail: self::normalizeNullableString($options['thumbnail'] ?? null),
            banner: self::normalizeNullableString($options['banner'] ?? null),
            contentSetting: is_array($options['content_setting'] ?? null) ? $options['content_setting'] : null,
            version: (int) ($options['version'] ?? 1),
            audit: AuditMetadata::fromArray($options),
        );
    }

    /**
     * Reconstitute a domain entity from persistence / model layer.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function reconstitute(array $attributes): self
    {
        return new self(
            id: (int) ($attributes['id'] ?? 0),
            categoryId: (int) ($attributes['category_id'] ?? 0),
            title: (string) ($attributes['title'] ?? ''),
            slug: (string) ($attributes['slug'] ?? ''),
            summary: (string) ($attributes['summary'] ?? ''),
            content: (string) ($attributes['content'] ?? ''),
            videoUrl: self::normalizeNullableString($attributes['video_url'] ?? null),
            authorId: self::parseNullableInt($attributes['author_id'] ?? null),
            priorityLevel: (int) ($attributes['priority_level'] ?? 1),
            viewCount: (int) ($attributes['view_count'] ?? 0),
            shareCount: (int) ($attributes['share_count'] ?? 0),
            commentCount: (int) ($attributes['comment_count'] ?? 0),
            likeCount: (int) ($attributes['like_count'] ?? 0),
            status: (string) ($attributes['status'] ?? 'draft'),
            publishedAt: self::parseNullableCarbon($attributes['published_at'] ?? null),
            thumbnail: self::normalizeNullableString($attributes['thumbnail'] ?? null),
            banner: self::normalizeNullableString($attributes['banner'] ?? null),
            contentSetting: is_array($attributes['content_setting'] ?? null) ? $attributes['content_setting'] : null,
            version: (int) ($attributes['version'] ?? 1),
            audit: AuditMetadata::fromArray($attributes),
            categoryName: isset($attributes['category_name']) ? (string) $attributes['category_name'] : null,
            authorName: isset($attributes['author_name']) ? (string) $attributes['author_name'] : null,
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    /**
     * Apply updates to the news item while preserving identity and audit info.
     *
     * @param  array<string, mixed>|null  $contentSetting
     */
    public function applyUpdate(
        int $categoryId,
        string $title,
        string $slug,
        string $summary,
        string $content,
        ?string $videoUrl,
        ?int $authorId,
        int $priorityLevel,
        string $status,
        ?Carbon $publishedAt,
        ?string $thumbnail,
        ?string $banner,
        ?array $contentSetting,
        ?int $updatedBy = null,
        ?int $version = null,
    ): void {
        $this->categoryId = $categoryId;
        $this->title = trim($title);
        $this->slug = trim($slug);
        $this->summary = trim($summary);
        $this->content = $content;
        $this->videoUrl = self::normalizeNullableString($videoUrl);
        $this->authorId = $authorId;
        $this->priorityLevel = $priorityLevel;
        $this->status = $status;
        $this->publishedAt = $publishedAt;
        $this->thumbnail = self::normalizeNullableString($thumbnail);
        $this->banner = self::normalizeNullableString($banner);
        $this->contentSetting = $contentSetting;

        $this->refreshAudit($updatedBy);
        $this->applyVersion($version);
        $this->validate();
    }

    private function validate(): void
    {
        if (trim($this->title) === '') {
            throw new BusinessException('Tiêu đề tin tức không được để trống.');
        }

        if (trim($this->summary) === '') {
            throw new BusinessException('Tóm tắt tin tức không được để trống.');
        }

        if (trim($this->content) === '') {
            throw new BusinessException('Nội dung tin tức không được để trống.');
        }

        $this->validateVersion();
    }

    public function getCategoryId(): int
    {
        return $this->categoryId;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getSummary(): string
    {
        return $this->summary;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getVideoUrl(): ?string
    {
        return $this->videoUrl;
    }

    public function getAuthorId(): ?int
    {
        return $this->authorId;
    }

    public function getPriorityLevel(): int
    {
        return $this->priorityLevel;
    }

    public function getViewCount(): int
    {
        return $this->viewCount;
    }

    public function getShareCount(): int
    {
        return $this->shareCount;
    }

    public function getCommentCount(): int
    {
        return $this->commentCount;
    }

    public function getLikeCount(): int
    {
        return $this->likeCount;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getPublishedAt(): ?Carbon
    {
        return $this->publishedAt;
    }

    public function getThumbnail(): ?string
    {
        return $this->thumbnail;
    }

    public function getBanner(): ?string
    {
        return $this->banner;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getContentSetting(): ?array
    {
        return $this->contentSetting;
    }

    public function getCategoryName(): ?string
    {
        return $this->categoryName;
    }

    public function getAuthorName(): ?string
    {
        return $this->authorName;
    }

    public function getCreatedName(): ?string
    {
        return $this->createdName;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updatedName;
    }
}
