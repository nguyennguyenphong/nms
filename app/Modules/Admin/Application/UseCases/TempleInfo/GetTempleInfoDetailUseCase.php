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

    public function execute(int $id): TempleInfoEntity
    {
        return $this->service->findById($id);
    }
}
