<?php

namespace App\Modules\Admin\Presentation\ViewModels\ContentSetting;

use App\Models\ContentSetting;

class ContentSettingViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $content_type,
        public readonly ?int $content_id,
        public readonly ?string $status,
        public readonly ?int $sort_order,
        public readonly ?int $is_public,
        public readonly ?int $is_featured = 0,
        public readonly ?int $is_breaking = 0,
        public readonly ?int $is_repeated = 0,
        public readonly ?int $allow_comment = 1,
        public readonly ?int $allow_share = 1,
        public readonly ?int $allow_download = 0,
        public readonly ?int $allow_print = 0,
        public readonly ?string $notification_method = 'none',
        public readonly ?string $meta_title = null,
        public readonly ?string $slug = '',
        public readonly ?string $meta_description = null,
        public readonly ?string $meta_keywords = null,
        public readonly ?string $og_image = null,
        public readonly ?string $canonical_url = null,
        public readonly ?string $deleted_at = null,
        public readonly ?string $created_at = null,
        public readonly ?string $updated_at = null,
        public readonly ?int $created_by = null,
        public readonly ?int $updated_by = null,
        public readonly ?string $created_name = null,
        public readonly ?string $created_code = null,
        public readonly ?string $updated_name = null,
        public readonly ?string $updated_code = null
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
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            created_code: $entity->getCreatedCode(),
            updated_name: $entity->getUpdatedName(),
            updated_code: $entity->getUpdatedCode()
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
            is_public: $model->is_public ? 1 : 0,
            is_featured: $model->is_featured ? 1 : 0,
            is_breaking: $model->is_breaking ? 1 : 0,
            is_repeated: $model->is_repeated ? 1 : 0,
            allow_comment: $model->allow_comment ? 1 : 0,
            allow_share: $model->allow_share ? 1 : 0,
            allow_download: $model->allow_download ? 1 : 0,
            allow_print: $model->allow_print ? 1 : 0,
            notification_method: $model->notification_method ?? 'none',
            meta_title: $model->meta_title,
            slug: $model->slug,
            meta_description: $model->meta_description,
            meta_keywords: $model->meta_keywords ?? null,
            og_image: $model->og_image ?? null,
            canonical_url: $model->canonical_url ?? null,
            deleted_at: $model->deleted_at?->toDateTimeString(),
            created_at: $model->created_at?->toDateTimeString(),
            updated_at: $model->updated_at?->toDateTimeString(),
            created_by: $model->created_by,
            updated_by: $model->updated_by,
            created_name: $model->creator?->username ?? $model->creator?->name ?? null,
            created_code: null,
            updated_name: $model->updater?->username ?? $model->updater?->name ?? null,
            updated_code: null
        );
    }
}
