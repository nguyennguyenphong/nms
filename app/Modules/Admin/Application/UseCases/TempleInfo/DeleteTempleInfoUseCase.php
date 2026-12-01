<?php

namespace App\Modules\Admin\Application\UseCases\TempleInfo;

use App\Modules\Admin\Application\Services\TempleInfo\TempleInfoService;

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
