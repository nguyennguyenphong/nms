<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

class TempleNews
{
    public function __construct(
        private int $id,
        private int $category_id,
        private string $title,
        private string $slug,
        private string $summary,
        private string $content,
        private ?string $video_url = null,
        private ?int $author_id = null,
        private int $priority_level = 1,
        private int $view_count = 0,
        private int $share_count = 0,
        private int $comment_count = 0,
        private int $like_count = 0,
        private string $status = 'draft',
        private ?Carbon $published_at = null,
        private ?string $thumbnail = null,
        private ?string $banner = null,
        /** @var array<string, mixed>|null */
        private ?array $content_setting = null,
        private int $version = 1,
        private AuditMetadata $audit = new AuditMetadata,
        private ?string $category_name = null,
        private ?string $author_name = null,
        private ?string $created_name = null,
        private ?string $updated_name = null,
    ) {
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
    }

    /**
     * @param  array<string, mixed>|null  $content_setting
     */
    public static function create(
        int $category_id,
        string $title,
        string $slug,
        string $summary,
        string $content,
        ?string $video_url = null,
        ?int $author_id = null,
        int $priority_level = 1,
        string $status = 'draft',
        ?Carbon $published_at = null,
        ?string $thumbnail = null,
        ?string $banner = null,
        ?array $content_setting = null,
        ?int $created_by = null,
        ?int $updated_by = null,
        int $version = 1,
    ): self {
        return new self(
            id: 0,
            category_id: $category_id,
            title: trim($title),
            slug: trim($slug),
            summary: trim($summary),
            content: $content,
            video_url: $video_url,
            author_id: $author_id,
            priority_level: $priority_level,
            view_count: 0,
            share_count: 0,
            comment_count: 0,
            like_count: 0,
            status: $status,
            published_at: $published_at,
            thumbnail: $thumbnail,
            banner: $banner,
            content_setting: $content_setting,
            version: $version,
            audit: AuditMetadata::fromArray([
                'created_by' => $created_by,
                'updated_by' => $updated_by,
            ]),
        );
    }

    /**
     * @param  array<string, mixed>|null  $content_setting
     */
    public static function update(
        int $id,
        int $category_id,
        string $title,
        string $slug,
        string $summary,
        string $content,
        ?string $video_url = null,
        ?int $author_id = null,
        int $priority_level = 1,
        string $status = 'draft',
        ?Carbon $published_at = null,
        ?string $thumbnail = null,
        ?string $banner = null,
        ?array $content_setting = null,
        ?int $updated_by = null,
        int $version = 1,
    ): self {
        return new self(
            id: $id,
            category_id: $category_id,
            title: trim($title),
            slug: trim($slug),
            summary: trim($summary),
            content: $content,
            video_url: $video_url,
            author_id: $author_id,
            priority_level: $priority_level,
            view_count: 0,
            share_count: 0,
            comment_count: 0,
            like_count: 0,
            status: $status,
            published_at: $published_at,
            thumbnail: $thumbnail,
            banner: $banner,
            content_setting: $content_setting,
            version: $version,
            audit: AuditMetadata::fromArray([
                'updated_by' => $updated_by,
            ]),
        );
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getCategoryId(): int
    {
        return $this->category_id;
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
        return $this->video_url;
    }

    public function getAuthorId(): ?int
    {
        return $this->author_id;
    }

    public function getPriorityLevel(): int
    {
        return $this->priority_level;
    }

    public function getViewCount(): int
    {
        return $this->view_count;
    }

    public function getShareCount(): int
    {
        return $this->share_count;
    }

    public function getCommentCount(): int
    {
        return $this->comment_count;
    }

    public function getLikeCount(): int
    {
        return $this->like_count;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getPublishedAt(): ?Carbon
    {
        return $this->published_at;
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
        return $this->content_setting;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function getAudit(): AuditMetadata
    {
        return $this->audit;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->audit->getDeletedAt();
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->audit->getCreatedAt();
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->audit->getUpdatedAt();
    }

    public function getCreatedBy(): ?int
    {
        return $this->audit->getCreatedBy();
    }

    public function getUpdatedBy(): ?int
    {
        return $this->audit->getUpdatedBy();
    }

    public function getCategoryName(): ?string
    {
        return $this->category_name;
    }

    public function getAuthorName(): ?string
    {
        return $this->author_name;
    }

    public function getCreatedName(): ?string
    {
        return $this->created_name;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }
}
