<?php

namespace App\Admin\Application\UseCases\TempleInfo;

use App\Admin\Domain\Entities\TempleInfo as TempleInfoEntity;
use App\Admin\Services\TempleInfo\TempleInfoService;

class GetTempleInfoUseCase
{
    public function __construct(private readonly TempleInfoService $service) {}

    public function execute(): ?TempleInfoEntity
    {
        return $this->service->get();
    }
}
