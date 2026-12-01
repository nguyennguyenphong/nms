<?php

namespace App\Admin\Application\UseCases\ContentSetting;

use App\Admin\Domain\Entities\ContentSetting;
use App\Admin\Services\ContentSetting\ContentSettingService;

class GetAllContentSettingUseCase
{
    protected ContentSettingService $service;

    public function __construct(ContentSettingService $service)
    {
        $this->service = $service;
    }

    /** @return ContentSetting[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
