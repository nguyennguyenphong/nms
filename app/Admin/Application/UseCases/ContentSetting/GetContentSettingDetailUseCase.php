<?php

namespace App\Admin\Application\UseCases\ContentSetting;

use App\Admin\Domain\Entities\ContentSetting as ContentSettingEntity;
use App\Admin\Services\ContentSetting\ContentSettingService;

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
