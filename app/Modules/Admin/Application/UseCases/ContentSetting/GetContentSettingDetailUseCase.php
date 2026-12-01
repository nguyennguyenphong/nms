<?php

namespace App\Modules\Admin\Application\UseCases\ContentSetting;

use App\Modules\Admin\Application\Services\ContentSetting\ContentSettingService;
use App\Modules\Admin\Domain\Entities\ContentSetting as ContentSettingEntity;

class GetContentSettingDetailUseCase
{
    protected ContentSettingService $service;

    public function __construct(ContentSettingService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): ContentSettingEntity
    {
        return $this->service->findById($id);
    }
}
