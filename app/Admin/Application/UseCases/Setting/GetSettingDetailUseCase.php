<?php

namespace App\Admin\Application\UseCases\Setting;

use App\Admin\Domain\Entities\Setting as SettingEntity;
use App\Admin\Services\Setting\SettingService;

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
