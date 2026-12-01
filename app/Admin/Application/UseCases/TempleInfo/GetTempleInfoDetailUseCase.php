<?php

namespace App\Admin\Application\UseCases\TempleInfo;

use App\Admin\Domain\Entities\TempleInfo as TempleInfoEntity;
use App\Admin\Services\TempleInfo\TempleInfoService;

class GetTempleInfoDetailUseCase
{
    protected TempleInfoService $service;

    public function __construct(TempleInfoService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): TempleInfoEntity
    {
        return $this->service->findByCode($code);
    }
}
