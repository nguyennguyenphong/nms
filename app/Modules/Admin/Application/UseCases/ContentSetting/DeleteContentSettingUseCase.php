<?php

namespace App\Modules\Admin\Application\UseCases\ContentSetting;

use App\Modules\Admin\Application\Services\ContentSetting\ContentSettingService;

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
