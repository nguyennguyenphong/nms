<?php

namespace App\Admin\Application\UseCases\ContentSetting;

use App\Admin\Services\ContentSetting\ContentSettingService;

class DeleteContentSettingUseCase
{
    protected ContentSettingService $service;

    public function __construct(ContentSettingService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
