<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\ContentSetting;

use App\Models\ContentSetting;
use App\Modules\Admin\Domain\Entities\ContentSetting as ContentSettingEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class ContentSettingViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $contentType,
        public readonly int $contentId,
        public readonly string $status,
        public readonly int $sortOrder,
        public readonly bool $isPublic,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly bool $isFeatured = false,
        public readonly bool $isBreaking = false,
        public readonly bool $isRepeated = false,
        public readonly bool $allowComment = true,
        public readonly bool $allowShare = true,
        public readonly bool $allowDownload = false,
        public readonly bool $allowPrint = false,
        public readonly string $notificationMethod = 'none',
        public readonly ?string $metaTitle = null,
        public readonly string $slug = '',
        public readonly ?string $metaDescription = null,
        public readonly ?string $metaKeywords = null,
        public readonly ?string $canonicalUrl = null,
        public readonly ?string $deletedAt = null,
        public readonly ?int $createdBy = null,
        public readonly ?int $updatedBy = null,
        public readonly ?string $createdName = null,
        public readonly ?string $updatedName = null,
    ) {}

    public static function fromEntity(?ContentSettingEntity $entity): ?self
    {
        if (! $entity) {
            return null;
        }

        return new self(
            id: $entity->getId(),
            contentType: $entity->getContentType(),
            contentId: $entity->getContentId(),
            status: (string) $entity->getStatus(),
            sortOrder: $entity->getSortOrder(),
            isPublic: (bool) $entity->getIsPublic(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $entity->getUpdatedAt()?->toDateTimeString() ?? '',
            isFeatured: (bool) ($entity->getIsFeatured() ?? false),
            isBreaking: (bool) $entity->getIsBreaking(),
            isRepeated: (bool) $entity->getIsRepeated(),
            allowComment: (bool) $entity->getAllowComment(),
            allowShare: (bool) $entity->getAllowShare(),
            allowDownload: (bool) $entity->getAllowDownload(),
            allowPrint: (bool) $entity->getAllowPrint(),
            notificationMethod: $entity->getNotificationMethod(),
            metaTitle: $entity->getMetaTitle(),
            slug: $entity->getSlug(),
            metaDescription: $entity->getMetaDescription(),
            metaKeywords: $entity->getMetaKeywords(),
            canonicalUrl: $entity->getCanonicalUrl(),
            deletedAt: $entity->getDeletedAt()?->toDateTimeString(),
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
        );
    }

    public static function fromModel(?ContentSetting $model): ?self
    {
        if (! $model) {
            return null;
        }

        return new self(
            id: $model->id,
            contentType: $model->content_type,
            contentId: $model->content_id,
            status: (string) $model->status,
            sortOrder: $model->sort_order,
            isPublic: (bool) $model->is_public,
            createdAt: $model->created_at?->toDateTimeString() ?? '',
            updatedAt: $model->updated_at?->toDateTimeString() ?? '',
            isFeatured: (bool) $model->is_featured,
            isBreaking: (bool) $model->is_breaking,
            isRepeated: (bool) $model->is_repeated,
            allowComment: (bool) $model->allow_comment,
            allowShare: (bool) $model->allow_share,
            allowDownload: (bool) $model->allow_download,
            allowPrint: (bool) $model->allow_print,
            notificationMethod: $model->notification_method ?? 'none',
            metaTitle: $model->meta_title,
            slug: $model->slug,
            metaDescription: $model->meta_description,
            metaKeywords: $model->meta_keywords ?? null,
            canonicalUrl: $model->canonical_url ?? null,
            deletedAt: $model->deleted_at?->toDateTimeString(),
            createdBy: $model->created_by,
            updatedBy: $model->updated_by,
            createdName: $model->creator?->username ?? $model->creator?->name ?? null,
            updatedName: $model->updater?->username ?? $model->updater?->name ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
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
            'meta_title' => $this->metaTitle,
            'slug' => $this->slug,
            'meta_description' => $this->metaDescription,
            'meta_keywords' => $this->metaKeywords,
            'canonical_url' => $this->canonicalUrl,
            'deleted_at' => $this->deletedAt,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
        ];
    }
}
