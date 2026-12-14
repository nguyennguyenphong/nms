<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

class ContentSetting extends BaseEntity
{
    use HasAuditMetadata;

    private string $contentType;

    private int $contentId;

    private string $status;

    private int $sortOrder;

    private bool $isFeatured;

    private bool $isPublic;

    private bool $isBreaking;

    private bool $isRepeated;

    private bool $allowComment;

    private bool $allowShare;

    private bool $allowDownload;

    private bool $allowPrint;

    private string $notificationMethod;

    private ?string $metaTitle;

    private string $slug;

    private ?string $metaDescription;

    private ?string $metaKeywords;

    private ?string $canonicalUrl;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        string $content_type,
        int $content_id,
        string $status,
        int $sort_order,
        bool $is_featured,
        bool $is_public,
        bool $is_breaking,
        bool $is_repeated,
        bool $allow_comment,
        bool $allow_share,
        bool $allow_download,
        bool $allow_print,
        string $notification_method,
        ?string $meta_title,
        string $slug,
        ?string $meta_description,
        ?string $meta_keywords,
        ?string $canonical_url,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->contentType = $content_type;
        $this->contentId = $content_id;
        $this->status = $status;
        $this->sortOrder = $sort_order;
        $this->isFeatured = $is_featured;
        $this->isPublic = $is_public;
        $this->isBreaking = $is_breaking;
        $this->isRepeated = $is_repeated;
        $this->allowComment = $allow_comment;
        $this->allowShare = $allow_share;
        $this->allowDownload = $allow_download;
        $this->allowPrint = $allow_print;
        $this->notificationMethod = $notification_method;
        $this->metaTitle = $meta_title;
        $this->slug = $slug;
        $this->metaDescription = $meta_description;
        $this->metaKeywords = $meta_keywords;
        $this->canonicalUrl = $canonical_url;
        $this->audit = new AuditMetadata(
            deletedAt: $deleted_at,
            createdAt: $created_at,
            updatedAt: $updated_at,
            createdBy: $created_by,
            updatedBy: $updated_by,
        );
        $this->createdName = $created_name;
        $this->updatedName = $updated_name;
    }

    public static function create(
        ?string $content_type,
        ?int $content_id,
        ?string $status,
        ?int $sort_order,
        ?bool $is_featured,
        ?bool $is_public,
        ?bool $is_breaking,
        ?bool $is_repeated,
        ?bool $allow_comment,
        ?bool $allow_share,
        ?bool $allow_download,
        ?bool $allow_print,
        ?string $notification_method,
        ?string $meta_title,
        ?string $slug,
        ?string $meta_description,
        ?string $meta_keywords,
        ?string $canonical_url,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            (string) $content_type,
            (int) $content_id,
            (string) $status,
            (int) $sort_order,
            (bool) $is_featured,
            (bool) $is_public,
            (bool) $is_breaking,
            (bool) $is_repeated,
            (bool) $allow_comment,
            (bool) $allow_share,
            (bool) $allow_download,
            (bool) $allow_print,
            (string) $notification_method,
            $meta_title,
            (string) $slug,
            $meta_description,
            $meta_keywords,
            $canonical_url,
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        int $id,
        ?string $content_type,
        ?int $content_id,
        ?string $status,
        ?int $sort_order,
        ?bool $is_featured,
        ?bool $is_public,
        ?bool $is_breaking,
        ?bool $is_repeated,
        ?bool $allow_comment,
        ?bool $allow_share,
        ?bool $allow_download,
        ?bool $allow_print,
        ?string $notification_method,
        ?string $meta_title,
        ?string $slug,
        ?string $meta_description,
        ?string $meta_keywords,
        ?string $canonical_url,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            (string) $content_type,
            (int) $content_id,
            (string) $status,
            (int) $sort_order,
            (bool) $is_featured,
            (bool) $is_public,
            (bool) $is_breaking,
            (bool) $is_repeated,
            (bool) $allow_comment,
            (bool) $allow_share,
            (bool) $allow_download,
            (bool) $allow_print,
            (string) $notification_method,
            $meta_title,
            (string) $slug,
            $meta_description,
            $meta_keywords,
            $canonical_url,
            null,
            null,
            null,
            null,
            $updated_by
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
            content_type: (string) ($attributes['content_type'] ?? ''),
            content_id: (int) ($attributes['content_id'] ?? 0),
            status: (string) ($attributes['status'] ?? ''),
            sort_order: (int) ($attributes['sort_order'] ?? 0),
            is_featured: (bool) ($attributes['is_featured'] ?? false),
            is_public: (bool) ($attributes['is_public'] ?? true),
            is_breaking: (bool) ($attributes['is_breaking'] ?? false),
            is_repeated: (bool) ($attributes['is_repeated'] ?? false),
            allow_comment: (bool) ($attributes['allow_comment'] ?? true),
            allow_share: (bool) ($attributes['allow_share'] ?? true),
            allow_download: (bool) ($attributes['allow_download'] ?? false),
            allow_print: (bool) ($attributes['allow_print'] ?? false),
            notification_method: (string) ($attributes['notification_method'] ?? ''),
            meta_title: self::normalizeNullableString($attributes['meta_title'] ?? null),
            slug: (string) ($attributes['slug'] ?? ''),
            meta_description: self::normalizeNullableString($attributes['meta_description'] ?? null),
            meta_keywords: self::normalizeNullableString($attributes['meta_keywords'] ?? null),
            canonical_url: self::normalizeNullableString($attributes['canonical_url'] ?? null),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: self::normalizeNullableString($attributes['created_name'] ?? null),
            updated_name: self::normalizeNullableString($attributes['updated_name'] ?? null),
        );
    }

    public function getContentType(): string
    {
        return $this->contentType;
    }

    public function getContentId(): int
    {
        return $this->contentId;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getSortOrder(): int
    {
        return $this->sortOrder;
    }

    public function getIsFeatured(): bool
    {
        return $this->isFeatured;
    }

    public function getIsPublic(): bool
    {
        return $this->isPublic;
    }

    public function getIsBreaking(): bool
    {
        return $this->isBreaking;
    }

    public function getIsRepeated(): bool
    {
        return $this->isRepeated;
    }

    public function getAllowComment(): bool
    {
        return $this->allowComment;
    }

    public function getAllowShare(): bool
    {
        return $this->allowShare;
    }

    public function getAllowDownload(): bool
    {
        return $this->allowDownload;
    }

    public function getAllowPrint(): bool
    {
        return $this->allowPrint;
    }

    public function getNotificationMethod(): string
    {
        return $this->notificationMethod;
    }

    public function getMetaTitle(): ?string
    {
        return $this->metaTitle;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getMetaDescription(): ?string
    {
        return $this->metaDescription;
    }

    public function getMetaKeyWords(): ?string
    {
        return $this->metaKeywords;
    }

    public function getCanonicalUrl(): ?string
    {
        return $this->canonicalUrl;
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

    public function getCreatedName(): ?string
    {
        return $this->createdName;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updatedName;
    }
}
