<?php

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Exceptions\BusinessException;
use Carbon\Carbon;

class TempleNews
{
    private ?int $id;

    private ?string $code;

    private int $category_id;

    private string $title;

    private ?string $slug;

    private string $summary;

    private string $content;

    private ?string $video_url;

    private ?int $author_id;

    private int $priority_level;

    private int $view_count;

    private int $share_count;

    private int $comment_count;

    private int $like_count;

    private string $status;

    private ?Carbon $published_at;

    private ?string $thumbnail;

    private ?string $banner;

    private ?array $content_setting;

    private int $version;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $created_code;

    private ?string $updated_name;

    private ?string $updated_code;

    private ?string $category_name;

    private ?string $category_code;

    private ?string $author_name;

    private ?string $author_code;

    public function __construct(
        ?int $id,
        ?string $code,
        int $category_id,
        string $title,
        ?string $slug,
        string $summary,
        string $content,
        ?string $video_url = null,
        ?int $author_id = null,
        int $priority_level = 1,
        int $view_count = 0,
        int $share_count = 0,
        int $comment_count = 0,
        int $like_count = 0,
        string $status = 'draft',
        ?Carbon $published_at = null,
        ?string $thumbnail = null,
        ?string $banner = null,
        ?array $content_setting = null,
        int $version = 1,
        ?Carbon $deleted_at = null,
        ?Carbon $created_at = null,
        ?Carbon $updated_at = null,
        ?int $created_by = null,
        ?int $updated_by = null,
        ?string $created_name = null,
        ?string $created_code = null,
        ?string $updated_name = null,
        ?string $updated_code = null,
        ?string $category_name = null,
        ?string $category_code = null,
        ?string $author_name = null,
        ?string $author_code = null
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->category_id = $category_id;
        $this->title = $title;
        $this->slug = $slug;
        $this->summary = $summary;
        $this->content = $content;
        $this->video_url = $video_url;
        $this->author_id = $author_id;
        $this->priority_level = $priority_level;
        $this->view_count = $view_count;
        $this->share_count = $share_count;
        $this->comment_count = $comment_count;
        $this->like_count = $like_count;
        $this->status = $status;
        $this->published_at = $published_at;
        $this->thumbnail = $thumbnail;
        $this->banner = $banner;
        $this->content_setting = $content_setting;
        $this->version = $version;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->created_code = $created_code;
        $this->updated_name = $updated_name;
        $this->updated_code = $updated_code;
        $this->category_name = $category_name;
        $this->category_code = $category_code;
        $this->author_name = $author_name;
        $this->author_code = $author_code;
    }

    private static function validateBusinessLogic(string $title, string $summary, string $content): void
    {
        if (empty(trim($title))) {
            throw new BusinessException('Tiêu đề tin tức không được để trống');
        }
        if (empty(trim($summary))) {
            throw new BusinessException('Tóm tắt tin tức không được để trống');
        }
        if (empty(trim($content))) {
            throw new BusinessException('Nội dung tin tức không được để trống');
        }
    }

    public static function create(
        ?string $code,
        int $category_id,
        string $title,
        ?string $slug,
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
        int $version = 1
    ): self {
        self::validateBusinessLogic($title, $summary, $content);

        return new self(
            id: null,
            code: $code,
            category_id: $category_id,
            title: $title,
            slug: $slug,
            summary: $summary,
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
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: $created_by,
            updated_by: $updated_by
        );
    }

    public static function update(
        ?int $id,
        string $code,
        int $category_id,
        string $title,
        ?string $slug,
        string $summary,
        string $content,
        ?string $video_url = null,
        ?int $author_id = null,
        int $priority_level = 1,
        int $view_count = 0,
        int $share_count = 0,
        int $comment_count = 0,
        int $like_count = 0,
        string $status = 'draft',
        ?Carbon $published_at = null,
        ?string $thumbnail = null,
        ?string $banner = null,
        ?array $content_setting = null,
        ?int $updated_by = null,
        int $version = 1
    ): self {
        self::validateBusinessLogic($title, $summary, $content);

        return new self(
            id: $id,
            code: $code,
            category_id: $category_id,
            title: $title,
            slug: $slug,
            summary: $summary,
            content: $content,
            video_url: $video_url,
            author_id: $author_id,
            priority_level: $priority_level,
            view_count: $view_count,
            share_count: $share_count,
            comment_count: $comment_count,
            like_count: $like_count,
            status: $status,
            published_at: $published_at,
            thumbnail: $thumbnail,
            banner: $banner,
            content_setting: $content_setting,
            version: $version,
            updated_by: $updated_by
        );
    }

    // Getters
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function getCategoryId(): int
    {
        return $this->category_id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getSlug(): ?string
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

    public function getContentSetting(): ?array
    {
        return $this->content_setting;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->deleted_at;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->updated_at;
    }

    public function getCreatedBy(): ?int
    {
        return $this->created_by;
    }

    public function getUpdatedBy(): ?int
    {
        return $this->updated_by;
    }

    public function getCreatedName(): ?string
    {
        return $this->created_name;
    }

    public function getCreatedCode(): ?string
    {
        return $this->created_code;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }

    public function getUpdatedCode(): ?string
    {
        return $this->updated_code;
    }

    public function getCategoryName(): ?string
    {
        return $this->category_name;
    }

    public function getCategoryCode(): ?string
    {
        return $this->category_code;
    }

    public function getAuthorName(): ?string
    {
        return $this->author_name;
    }

    public function getAuthorCode(): ?string
    {
        return $this->author_code;
    }
}
