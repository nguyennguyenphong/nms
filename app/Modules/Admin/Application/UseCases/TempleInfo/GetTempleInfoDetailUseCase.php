<?php

namespace App\Modules\Admin\Application\UseCases\TempleInfo;

use App\Modules\Admin\Application\Services\TempleInfo\TempleInfoService;
use App\Modules\Admin\Domain\Entities\TempleInfo as TempleInfoEntity;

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
