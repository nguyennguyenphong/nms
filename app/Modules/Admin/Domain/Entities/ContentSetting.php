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
        string $contentType,
        int $contentId,
        string $status,
        int $sortOrder,
        bool $isFeatured,
        bool $isPublic,
        bool $isBreaking,
        bool $isRepeated,
        bool $allowComment,
        bool $allowShare,
        bool $allowDownload,
        bool $allowPrint,
        string $notificationMethod,
        ?string $metaTitle,
        string $slug,
        ?string $metaDescription,
        ?string $metaKeywords,
        ?string $canonicalUrl,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->contentType = $contentType;
        $this->contentId = $contentId;
        $this->status = $status;
        $this->sortOrder = $sortOrder;
        $this->isFeatured = $isFeatured;
        $this->isPublic = $isPublic;
        $this->isBreaking = $isBreaking;
        $this->isRepeated = $isRepeated;
        $this->allowComment = $allowComment;
        $this->allowShare = $allowShare;
        $this->allowDownload = $allowDownload;
        $this->allowPrint = $allowPrint;
        $this->notificationMethod = $notificationMethod;
        $this->metaTitle = $metaTitle;
        $this->slug = $slug;
        $this->metaDescription = $metaDescription;
        $this->metaKeywords = $metaKeywords;
        $this->canonicalUrl = $canonicalUrl;
        $this->audit = new AuditMetadata(
            deletedAt: $deletedAt,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
        );
        $this->createdName = $createdName;
        $this->updatedName = $updatedName;
    }

    public static function create(
        ?string $contentType,
        ?int $contentId,
        ?string $status,
        ?int $sortOrder,
        ?bool $isFeatured,
        ?bool $isPublic,
        ?bool $isBreaking,
        ?bool $isRepeated,
        ?bool $allowComment,
        ?bool $allowShare,
        ?bool $allowDownload,
        ?bool $allowPrint,
        ?string $notificationMethod,
        ?string $metaTitle,
        ?string $slug,
        ?string $metaDescription,
        ?string $metaKeywords,
        ?string $canonicalUrl,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            (string) $contentType,
            (int) $contentId,
            (string) $status,
            (int) $sortOrder,
            (bool) $isFeatured,
            (bool) $isPublic,
            (bool) $isBreaking,
            (bool) $isRepeated,
            (bool) $allowComment,
            (bool) $allowShare,
            (bool) $allowDownload,
            (bool) $allowPrint,
            (string) $notificationMethod,
            $metaTitle,
            (string) $slug,
            $metaDescription,
            $metaKeywords,
            $canonicalUrl,
            null,
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    public static function update(
        int $id,
        ?string $contentType,
        ?int $contentId,
        ?string $status,
        ?int $sortOrder,
        ?bool $isFeatured,
        ?bool $isPublic,
        ?bool $isBreaking,
        ?bool $isRepeated,
        ?bool $allowComment,
        ?bool $allowShare,
        ?bool $allowDownload,
        ?bool $allowPrint,
        ?string $notificationMethod,
        ?string $metaTitle,
        ?string $slug,
        ?string $metaDescription,
        ?string $metaKeywords,
        ?string $canonicalUrl,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            (string) $contentType,
            (int) $contentId,
            (string) $status,
            (int) $sortOrder,
            (bool) $isFeatured,
            (bool) $isPublic,
            (bool) $isBreaking,
            (bool) $isRepeated,
            (bool) $allowComment,
            (bool) $allowShare,
            (bool) $allowDownload,
            (bool) $allowPrint,
            (string) $notificationMethod,
            $metaTitle,
            (string) $slug,
            $metaDescription,
            $metaKeywords,
            $canonicalUrl,
            null,
            null,
            null,
            null,
            $updatedBy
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
            contentType: (string) ($attributes['content_type'] ?? ''),
            contentId: (int) ($attributes['content_id'] ?? 0),
            status: (string) ($attributes['status'] ?? ''),
            sortOrder: (int) ($attributes['sort_order'] ?? 0),
            isFeatured: (bool) ($attributes['is_featured'] ?? false),
            isPublic: (bool) ($attributes['is_public'] ?? true),
            isBreaking: (bool) ($attributes['is_breaking'] ?? false),
            isRepeated: (bool) ($attributes['is_repeated'] ?? false),
            allowComment: (bool) ($attributes['allow_comment'] ?? true),
            allowShare: (bool) ($attributes['allow_share'] ?? true),
            allowDownload: (bool) ($attributes['allow_download'] ?? false),
            allowPrint: (bool) ($attributes['allow_print'] ?? false),
            notificationMethod: (string) ($attributes['notification_method'] ?? ''),
            metaTitle: self::normalizeNullableString($attributes['meta_title'] ?? null),
            slug: (string) ($attributes['slug'] ?? ''),
            metaDescription: self::normalizeNullableString($attributes['meta_description'] ?? null),
            metaKeywords: self::normalizeNullableString($attributes['meta_keywords'] ?? null),
            canonicalUrl: self::normalizeNullableString($attributes['canonical_url'] ?? null),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: self::normalizeNullableString($attributes['created_name'] ?? null),
            updatedName: self::normalizeNullableString($attributes['updated_name'] ?? null),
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
