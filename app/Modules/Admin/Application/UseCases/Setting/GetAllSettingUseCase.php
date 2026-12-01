<?php

namespace App\Modules\Admin\Application\UseCases\Setting;

use App\Modules\Admin\Application\Services\Setting\SettingService;
use App\Modules\Admin\Domain\Entities\Setting;

class GetAllSettingUseCase
{
    protected SettingService $service;

    public function __construct(SettingService $service)
    {
        $this->service = $service;
    }

    /** @return Setting[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
