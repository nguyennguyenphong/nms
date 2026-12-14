<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\ContentSetting;

use App\Modules\Admin\Application\Contracts\Repositories\ContentSettingRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\ContentSetting as ContentSettingEntity;
use Illuminate\Support\Str;

class ContentSettingService extends BaseService
{
    public function __construct(
        protected ContentSettingRepositoryInterface $settingRepository
    ) {}

    /**
     * Find the configuration settings based on polymorphic relationships.
     */
    public function findByPolymorphic(string $contentType, string $contentCode): ?ContentSettingEntity
    {
        return $this->settingRepository->findByPolymorphic($contentType, $contentCode);
    }

    /**
     * Create a new content configuration.
     *
     * @param  array<string, mixed>  $data
     */
    public function createSetting(array $data, string $contentType, int $contentId, int $id): ContentSettingEntity
    {
        $id = (string) Str::uuid7();

        $settingEntity = ContentSettingEntity::create(
            content_type: $contentType,
            content_id: $contentId,
            status: $data['status'] ?? 0,
            sort_order: $data['sort_order'] ?? 1,
            is_public: $data['is_public'] ?? false,
            is_featured: $data['is_featured'] ?? false,
            is_breaking: $data['is_breaking'] ?? false,
            is_repeated: $data['is_repeated'] ?? false,
            allow_comment: $data['allow_comment'] ?? true,
            allow_share: $data['allow_share'] ?? true,
            allow_download: $data['allow_download'] ?? false,
            allow_print: $data['allow_print'] ?? false,
            notification_method: $data['notification_method'] ?? 'none',
            slug: $data['slug'],
            meta_title: $data['meta_title'] ?? null,
            meta_description: $data['meta_description'] ?? null,
            meta_keywords: $data['meta_keywords'] ?? null,
            canonical_url: $data['canonical_url'] ?? null,
            created_by: $data['created_by'],
            updated_by: $data['updated_by']
        );

        return $this->settingRepository->create($settingEntity);
    }

    /**
     * Update a new content configuration.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateSetting(ContentSettingEntity $existingSetting, array $data): ContentSettingEntity
    {
        $updatedSettingEntity = ContentSettingEntity::update(
            id: $existingSetting->getId(),
            content_type: $existingSetting->getContentType(),
            content_id: $existingSetting->getContentId(),
            status: $data['status'] ?? 0,
            sort_order: $data['sort_order'] ?? 1,
            is_public: $data['is_public'] ?? 0,
            is_featured: $data['is_featured'] ?? 0,
            is_breaking: $data['is_breaking'] ?? 0,
            is_repeated: $data['is_repeated'] ?? 0,
            allow_comment: $data['allow_comment'] ?? 1,
            allow_share: $data['allow_share'] ?? 1,
            allow_download: $data['allow_download'] ?? 0,
            allow_print: $data['allow_print'] ?? 0,
            notification_method: $data['notification_method'] ?? 'none',
            slug: $data['slug'],
            meta_title: $data['meta_title'] ?? null,
            meta_description: $data['meta_description'] ?? null,
            meta_keywords: $data['meta_keywords'] ?? null,
            canonical_url: $data['canonical_url'] ?? null,
            updated_by: $data['updated_by']
        );

        return $this->settingRepository->update($updatedSettingEntity);
    }

    /**
     * Check for changes to configuration data (Dirty Check).
     *
     * @param  array<string, mixed>  $data
     */
    public function hasChanges(ContentSettingEntity $setting, array $data): bool
    {
        return $setting->getStatus() !== (int) ($data['status'] ?? 0)
            || $setting->getSortOrder() !== (int) ($data['sort_order'] ?? 1)
            || $setting->getIsPublic() !== (bool) ($data['is_public'] ?? false)
            || $setting->getIsFeatured() !== (bool) ($data['_is_featured'] ?? false)
            || $setting->getIsBreaking() !== (bool) ($data['is_breaking'] ?? false)
            || $setting->getIsRepeated() !== (bool) ($data['is_repeated'] ?? false)
            || $setting->getAllowComment() !== (bool) ($data['allow_comment'] ?? true)
            || $setting->getAllowShare() !== (bool) ($data['allow_share'] ?? true)
            || $setting->getAllowDownload() !== (bool) ($data['allow_download'] ?? false)
            || $setting->getAllowPrint() !== (bool) ($data['allow_print'] ?? false)
            || trim($setting->getNotificationMethod()) !== trim($data['notification_method'] ?? 'none')
            || trim($setting->getSlug()) !== trim($data['slug'])
            || trim((string) $setting->getMetaTitle()) !== trim((string) ($data['meta_title'] ?? ''))
            || trim((string) $setting->getMetaDescription()) !== trim((string) ($data['meta_description'] ?? ''))
            || trim((string) $setting->getMetaKeywords()) !== trim((string) ($data['meta_keywords'] ?? ''))
            || trim((string) $setting->getCanonicalUrl()) !== trim((string) ($data['canonical_url'] ?? ''));
    }
}
