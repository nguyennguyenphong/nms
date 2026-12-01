<?php

namespace App\Modules\Admin\Presentation\ViewModels\ContentSetting;

use App\Models\ContentSetting;

class ContentSettingViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $content_type,
        public readonly int $content_id,
        public readonly string $status,
        public readonly int $sort_order,
        public readonly bool $is_public,
        public readonly string $created_at,
        public readonly string $updated_at,
        public readonly bool $is_featured = false,
        public readonly bool $is_breaking = false,
        public readonly bool $is_repeated = false,
        public readonly bool $allow_comment = true,
        public readonly bool $allow_share = true,
        public readonly bool $allow_download = false,
        public readonly bool $allow_print = false,
        public readonly string $notification_method = 'none',
        public readonly ?string $meta_title = null,
        public readonly string $slug = '',
        public readonly ?string $meta_description = null,
        public readonly ?string $meta_keywords = null,
        public readonly ?string $og_image = null,
        public readonly ?string $canonical_url = null,
        public readonly ?string $deleted_at = null,
        public readonly ?int $created_by = null,
        public readonly ?int $updated_by = null,
        public readonly ?string $created_name = null,
        public readonly ?string $updated_name = null,
    ) {}

    public static function fromEntity($entity): ?self
    {
        if (! $entity) {
            return null;
        }

        return new self(
            id: $entity->getId(),
            content_type: $entity->getContentType(),
            content_id: $entity->getContentId(),
            status: (string) $entity->getStatus(),
            sort_order: $entity->getSortOrder(),
            is_public: $entity->getIsPublic(),
            is_featured: $entity->getIsFeatured() ?? 0,
            is_breaking: $entity->getIsBreaking(),
            is_repeated: $entity->getIsRepeated(),
            allow_comment: $entity->getAllowComment(),
            allow_share: $entity->getAllowShare(),
            allow_download: $entity->getAllowDownload(),
            allow_print: $entity->getAllowPrint(),
            notification_method: $entity->getNotificationMethod(),
            meta_title: $entity->getMetaTitle(),
            slug: $entity->getSlug(),
            meta_description: $entity->getMetaDescription(),
            meta_keywords: $entity->getMetaKeywords(),
            og_image: $entity->getOgImage(),
            canonical_url: $entity->getCanonicalUrl(),
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            updated_name: $entity->getUpdatedName(),
        );
    }

    public static function fromModel(?ContentSetting $model): ?self
    {
        if (! $model) {
            return null;
        }

        return new self(
            id: $model->id,
            content_type: $model->content_type,
            content_id: $model->content_id,
            status: (string) $model->status,
            sort_order: $model->sort_order,
            is_public: (bool) $model->is_public,
            is_featured: (bool) $model->is_featured,
            is_breaking: (bool) $model->is_breaking,
            is_repeated: (bool) $model->is_repeated,
            allow_comment: (bool) $model->allow_comment,
            allow_share: (bool) $model->allow_share,
            allow_download: (bool) $model->allow_download,
            allow_print: (bool) $model->allow_print,
            notification_method: $model->notification_method ?? 'none',
            meta_title: $model->meta_title,
            slug: $model->slug,
            meta_description: $model->meta_description,
            meta_keywords: $model->meta_keywords ?? null,
            og_image: $model->og_image ?? null,
            canonical_url: $model->canonical_url ?? null,
            deleted_at: $model->deleted_at?->toDateTimeString(),
            created_at: $model->created_at->toDateTimeString(),
            updated_at: $model->updated_at->toDateTimeString(),
            created_by: $model->created_by,
            updated_by: $model->updated_by,
            created_name: $model->creator?->username ?? $model->creator?->name ?? null,
            updated_name: $model->updater?->username ?? $model->updater?->name ?? null,
        );
    }
}
