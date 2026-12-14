<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\ContentSetting;

use App\Modules\Admin\Application\Services\ContentSetting\ContentSettingService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\ContentSetting as ContentSettingEntity;

class CreateContentSettingUseCase extends BaseUseCase
{
    public function __construct(protected ContentSettingService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): ContentSettingEntity
    {
        $authId = $this->resolveAuthId();

        $entity = ContentSettingEntity::create(
            contentType: isset($data['content_type']) ? (string) $data['content_type'] : null,
            contentId: isset($data['content_id']) ? (int) $data['content_id'] : null,
            status: isset($data['status']) ? (string) $data['status'] : null,
            sortOrder: isset($data['sort_order']) ? (int) $data['sort_order'] : null,
            isPublic: isset($data['is_public']) ? (bool) $data['is_public'] : null,
            isBreaking: isset($data['is_breaking']) ? (bool) $data['is_breaking'] : null,
            isRepeated: isset($data['is_repeated']) ? (bool) $data['is_repeated'] : null,
            allowComment: isset($data['allow_comment']) ? (bool) $data['allow_comment'] : null,
            allowShare: isset($data['allow_share']) ? (bool) $data['allow_share'] : null,
            allowDownload: isset($data['allow_download']) ? (bool) $data['allow_download'] : null,
            allowPrint: isset($data['allow_print']) ? (bool) $data['allow_print'] : null,
            notificationMethod: isset($data['notification_method']) ? (string) $data['notification_method'] : null,
            metaTitle: isset($data['meta_title']) ? (string) $data['meta_title'] : null,
            slug: isset($data['slug']) ? (string) $data['slug'] : null,
            metaDescription: isset($data['meta_description']) ? (string) $data['meta_description'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
