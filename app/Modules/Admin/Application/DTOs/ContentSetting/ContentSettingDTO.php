<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\ContentSetting;

use App\Modules\Admin\Application\DTOs\Shared\BaseDTO;

/**
 * Data transfer object for ContentSetting operations.
 */
class ContentSettingDTO extends BaseDTO
{
    public function __construct(
        public readonly string $contentType,
        public readonly int $contentId,
        public readonly string $status,
        public readonly int $sortOrder,
        public readonly bool $isPublic,
        public readonly bool $isFeatured,
        public readonly bool $isBreaking,
        public readonly bool $isRepeated,
        public readonly bool $allowComment,
        public readonly bool $allowShare,
        public readonly bool $allowDownload,
        public readonly bool $allowPrint,
        public readonly string $notificationMethod,
        public readonly string $slug,
        public readonly ?string $metaTitle,
        public readonly ?string $metaDescription,
        public readonly ?string $metaKeywords,
        public readonly ?string $canonicalUrl,
        public readonly ?int $updatedBy,
        public readonly ?int $createdBy = null,
        public readonly ?int $id = null,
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
            contentType: (string) $data['content_type'],
            contentId: (int) $data['content_id'],
            status: (string) ($data['status'] ?? 'draft'),
            sortOrder: self::parseNullableInt($data['sort_order'] ?? null) ?? 1,
            isPublic: self::parseBool($data['is_public'] ?? null),
            isFeatured: self::parseBool($data['is_featured'] ?? null),
            isBreaking: self::parseBool($data['is_breaking'] ?? null),
            isRepeated: self::parseBool($data['is_repeated'] ?? null),
            allowComment: self::parseBool($data['allow_comment'] ?? null, true),
            allowShare: self::parseBool($data['allow_share'] ?? null, true),
            allowDownload: self::parseBool($data['allow_download'] ?? null),
            allowPrint: self::parseBool($data['allow_print'] ?? null),
            notificationMethod: (string) ($data['notification_method'] ?? 'none'),
            slug: (string) $data['slug'],
            metaTitle: self::normalizeNullableString($data['meta_title'] ?? null),
            metaDescription: self::normalizeNullableString($data['meta_description'] ?? null),
            metaKeywords: self::normalizeNullableString($data['meta_keywords'] ?? null),
            canonicalUrl: self::normalizeNullableString($data['canonical_url'] ?? null),
            updatedBy: $userId,
            createdBy: $userId,
            operation: 'create',
        );
    }

    /**
     * Build the DTO for the update workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forUpdate(array $data, int $id, string $slug, ?int $userId): self
    {
        return new self(
            contentType: (string) $data['content_type'],
            contentId: (int) $data['content_id'],
            status: (string) $data['status'],
            sortOrder: (int) $data['sort_order'],
            isPublic: self::parseBool($data['is_public']),
            isFeatured: self::parseBool($data['is_featured']),
            isBreaking: self::parseBool($data['is_breaking']),
            isRepeated: self::parseBool($data['is_repeated']),
            allowComment: self::parseBool($data['allow_comment']),
            allowShare: self::parseBool($data['allow_share']),
            allowDownload: self::parseBool($data['allow_download']),
            allowPrint: self::parseBool($data['allow_print']),
            notificationMethod: (string) $data['notification_method'],
            slug: $slug,
            metaTitle: self::normalizeNullableString($data['meta_title'] ?? null),
            metaDescription: self::normalizeNullableString($data['meta_description'] ?? null),
            metaKeywords: self::normalizeNullableString($data['meta_keywords'] ?? null),
            canonicalUrl: self::normalizeNullableString($data['canonical_url'] ?? null),
            updatedBy: $userId,
            id: $id,
            operation: 'update',
        );
    }

    /**
     * Convert the DTO to an array payload.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [
            'content_type' => $this->contentType,
            'content_id' => $this->contentId,
            'status' => $this->status,
            'sort_order' => $this->sortOrder,
            'is_public' => $this->isPublic,
            'is_featured' => $this->isFeatured,
            'is_breaking' => $this->isBreaking,
            'is_repeated' => $this->isRepeated,
            'allow_comment' => $this->allowComment,
            'allow_share' => $this->allowShare,
            'allow_download' => $this->allowDownload,
            'allow_print' => $this->allowPrint,
            'notification_method' => $this->notificationMethod,
            'slug' => $this->slug,
            'meta_title' => $this->metaTitle,
            'meta_description' => $this->metaDescription,
            'meta_keywords' => $this->metaKeywords,
            'canonical_url' => $this->canonicalUrl,
            'updated_by' => $this->updatedBy,
        ];

        if ($this->operation !== 'update') {
            $payload['created_by'] = $this->createdBy;
        }

        return $payload;
    }
}
