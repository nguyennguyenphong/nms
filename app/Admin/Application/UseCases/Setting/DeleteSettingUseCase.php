<?php

namespace App\Admin\Application\UseCases\Setting;

use App\Admin\Services\Setting\SettingService;

class DeleteSettingUseCase
{
    protected SettingService $service;

    public function __construct(SettingService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
