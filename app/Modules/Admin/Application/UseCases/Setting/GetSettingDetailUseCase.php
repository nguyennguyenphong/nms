<?php

namespace App\Modules\Admin\Application\UseCases\Setting;

use App\Modules\Admin\Application\Services\Setting\SettingService;
use App\Modules\Admin\Domain\Entities\Setting as SettingEntity;

class GetSettingDetailUseCase
{
    protected SettingService $service;

    public function __construct(SettingService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): SettingEntity
    {
        return $this->service->findById($id);
    }
}
