<?php

namespace App\Modules\Admin\Application\UseCases\ContentSetting;

use App\Modules\Admin\Application\Services\ContentSetting\ContentSettingService;
use App\Modules\Admin\Domain\Entities\ContentSetting as ContentSettingEntity;
use Illuminate\Support\Facades\Auth;

class UpdateContentSettingUseCase
{
    protected ContentSettingService $service;

    public function __construct(ContentSettingService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id, array $data): ContentSettingEntity
    {
        $existing = $this->service->findById($id);
        $entity = ContentSettingEntity::update(
            id: $existing->getId(),
            content_type: isset($data['content_type']) ? $data['content_type'] : $existing->getContentType(),
            content_id: isset($data['content_id']) ? $data['content_id'] : $existing->getContentId(),
            status: isset($data['status']) ? $data['status'] : $existing->getStatus(),
            sort_order: isset($data['sort_order']) ? $data['sort_order'] : $existing->getSortOrder(),
            is_public: isset($data['is_public']) ? $data['is_public'] : $existing->getIsPublic(),
            is_breaking: isset($data['is_breaking']) ? $data['is_breaking'] : $existing->getIsBreaking(),
            is_repeated: isset($data['is_repeated']) ? $data['is_repeated'] : $existing->getIsRepeated(),
            allow_comment: isset($data['allow_comment']) ? $data['allow_comment'] : $existing->getAllowComment(),
            allow_share: isset($data['allow_share']) ? $data['allow_share'] : $existing->getAllowShare(),
            allow_download: isset($data['allow_download']) ? $data['allow_download'] : $existing->getAllowDownload(),
            allow_print: isset($data['allow_print']) ? $data['allow_print'] : $existing->getAllowPrint(),
            notification_method: isset($data['notification_method']) ? $data['notification_method'] : $existing->getNotificationMethod(),
            meta_title: isset($data['meta_title']) ? $data['meta_title'] : $existing->getMetaTitle(),
            slug: isset($data['slug']) ? $data['slug'] : $existing->getSlug(),
            meta_description: isset($data['meta_description']) ? $data['meta_description'] : $existing->getMetaDescription(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
