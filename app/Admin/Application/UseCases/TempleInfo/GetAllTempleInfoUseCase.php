<?php

namespace App\Admin\Application\UseCases\TempleInfo;

use App\Admin\Domain\Entities\TempleInfo;
use App\Admin\Services\TempleInfo\TempleInfoService;

class GetAllTempleInfoUseCase
{
    protected TempleInfoService $service;

    public function __construct(TempleInfoService $service)
    {
        $this->service = $service;
    }

    /** @return TempleInfo[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
