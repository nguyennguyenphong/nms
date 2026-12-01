<?php

namespace App\Modules\Admin\Application\UseCases\ContentSetting;

use App\Modules\Admin\Application\Services\ContentSetting\ContentSettingService;
use App\Modules\Admin\Domain\Entities\ContentSetting;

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
