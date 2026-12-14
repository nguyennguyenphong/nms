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
            contentType: $contentType,
            contentId: $contentId,
            status: $data['status'] ?? 0,
            sortOrder: $data['sort_order'] ?? 1,
            isPublic: $data['is_public'] ?? false,
            isFeatured: $data['is_featured'] ?? false,
            isBreaking: $data['is_breaking'] ?? false,
            isRepeated: $data['is_repeated'] ?? false,
            allowComment: $data['allow_comment'] ?? true,
            allowShare: $data['allow_share'] ?? true,
            allowDownload: $data['allow_download'] ?? false,
            allowPrint: $data['allow_print'] ?? false,
            notificationMethod: $data['notification_method'] ?? 'none',
            slug: $data['slug'],
            metaTitle: $data['meta_title'] ?? null,
            metaDescription: $data['meta_description'] ?? null,
            metaKeywords: $data['meta_keywords'] ?? null,
            canonicalUrl: $data['canonical_url'] ?? null,
            createdBy: $data['created_by'],
            updatedBy: $data['updated_by']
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
            contentType: $existingSetting->getContentType(),
            contentId: $existingSetting->getContentId(),
            status: $data['status'] ?? 0,
            sortOrder: $data['sort_order'] ?? 1,
            isPublic: $data['is_public'] ?? 0,
            isFeatured: $data['is_featured'] ?? 0,
            isBreaking: $data['is_breaking'] ?? 0,
            isRepeated: $data['is_repeated'] ?? 0,
            allowComment: $data['allow_comment'] ?? 1,
            allowShare: $data['allow_share'] ?? 1,
            allowDownload: $data['allow_download'] ?? 0,
            allowPrint: $data['allow_print'] ?? 0,
            notificationMethod: $data['notification_method'] ?? 'none',
            slug: $data['slug'],
            metaTitle: $data['meta_title'] ?? null,
            metaDescription: $data['meta_description'] ?? null,
            metaKeywords: $data['meta_keywords'] ?? null,
            canonicalUrl: $data['canonical_url'] ?? null,
            updatedBy: $data['updated_by']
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
