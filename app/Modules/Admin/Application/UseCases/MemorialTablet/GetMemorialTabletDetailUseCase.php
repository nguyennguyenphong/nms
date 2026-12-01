<?php

namespace App\Modules\Admin\Application\UseCases\MemorialTablet;

use App\Modules\Admin\Application\Services\MemorialTablet\MemorialTabletService;
use App\Modules\Admin\Domain\Entities\MemorialTablet as MemorialTabletEntity;

class GetMemorialTabletDetailUseCase
{
    protected MemorialTabletService $service;

    public function __construct(MemorialTabletService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): MemorialTabletEntity
    {
        return $this->service->findByCode($code);
    }
}
