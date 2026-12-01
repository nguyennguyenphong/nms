<?php

namespace App\Admin\Application\UseCases\Setting;

use App\Admin\Domain\Entities\Setting;
use App\Admin\Services\Setting\SettingService;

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
