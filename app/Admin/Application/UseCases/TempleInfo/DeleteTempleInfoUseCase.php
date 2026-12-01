<?php

namespace App\Admin\Application\UseCases\TempleInfo;

use App\Admin\Services\TempleInfo\TempleInfoService;

class DeleteTempleInfoUseCase
{
    protected TempleInfoService $service;

    public function __construct(TempleInfoService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
