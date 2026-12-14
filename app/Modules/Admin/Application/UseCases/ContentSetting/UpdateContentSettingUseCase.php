<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\ContentSetting;

use App\Modules\Admin\Application\Services\ContentSetting\ContentSettingService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\ContentSetting as ContentSettingEntity;

class UpdateContentSettingUseCase extends BaseUseCase
{
    public function __construct(protected ContentSettingService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): ContentSettingEntity
    {
        $existing = $this->service->findById($id);
        $entity = ContentSettingEntity::update(
            id: $existing->getId(),
            contentType: isset($data['content_type']) ? (string) $data['content_type'] : $existing->getContentType(),
            contentId: isset($data['content_id']) ? (int) $data['content_id'] : $existing->getContentId(),
            status: isset($data['status']) ? (string) $data['status'] : $existing->getStatus(),
            sortOrder: isset($data['sort_order']) ? (int) $data['sort_order'] : $existing->getSortOrder(),
            isPublic: isset($data['is_public']) ? (bool) $data['is_public'] : $existing->getIsPublic(),
            isBreaking: isset($data['is_breaking']) ? (bool) $data['is_breaking'] : $existing->getIsBreaking(),
            isRepeated: isset($data['is_repeated']) ? (bool) $data['is_repeated'] : $existing->getIsRepeated(),
            allowComment: isset($data['allow_comment']) ? (bool) $data['allow_comment'] : $existing->getAllowComment(),
            allowShare: isset($data['allow_share']) ? (bool) $data['allow_share'] : $existing->getAllowShare(),
            allowDownload: isset($data['allow_download']) ? (bool) $data['allow_download'] : $existing->getAllowDownload(),
            allowPrint: isset($data['allow_print']) ? (bool) $data['allow_print'] : $existing->getAllowPrint(),
            notificationMethod: isset($data['notification_method']) ? (string) $data['notification_method'] : $existing->getNotificationMethod(),
            metaTitle: isset($data['meta_title']) ? (string) $data['meta_title'] : $existing->getMetaTitle(),
            slug: isset($data['slug']) ? (string) $data['slug'] : $existing->getSlug(),
            metaDescription: isset($data['meta_description']) ? (string) $data['meta_description'] : $existing->getMetaDescription(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
