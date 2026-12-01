<?php

namespace App\Modules\Admin\Application\UseCases\ContentSetting;

use App\Modules\Admin\Application\Services\ContentSetting\ContentSettingService;
use App\Modules\Admin\Domain\Entities\ContentSetting as ContentSettingEntity;
use Illuminate\Support\Facades\Auth;

class CreateContentSettingUseCase
{
    protected ContentSettingService $service;

    public function __construct(ContentSettingService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): ContentSettingEntity
    {
        $entity = ContentSettingEntity::create(
            content_type: isset($data['content_type']) ? $data['content_type'] : null,
            content_id: isset($data['content_id']) ? $data['content_id'] : null,
            status: isset($data['status']) ? $data['status'] : null,
            sort_order: isset($data['sort_order']) ? $data['sort_order'] : null,
            is_public: isset($data['is_public']) ? $data['is_public'] : null,
            is_breaking: isset($data['is_breaking']) ? $data['is_breaking'] : null,
            is_repeated: isset($data['is_repeated']) ? $data['is_repeated'] : null,
            allow_comment: isset($data['allow_comment']) ? $data['allow_comment'] : null,
            allow_share: isset($data['allow_share']) ? $data['allow_share'] : null,
            allow_download: isset($data['allow_download']) ? $data['allow_download'] : null,
            allow_print: isset($data['allow_print']) ? $data['allow_print'] : null,
            notification_method: isset($data['notification_method']) ? $data['notification_method'] : null,
            meta_title: isset($data['meta_title']) ? $data['meta_title'] : null,
            slug: isset($data['slug']) ? $data['slug'] : null,
            meta_description: isset($data['meta_description']) ? $data['meta_description'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
