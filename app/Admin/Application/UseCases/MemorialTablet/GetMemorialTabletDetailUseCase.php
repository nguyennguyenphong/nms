<?php

namespace App\Admin\Application\UseCases\MemorialTablet;

use App\Admin\Domain\Entities\MemorialTablet as MemorialTabletEntity;
use App\Admin\Services\MemorialTablet\MemorialTabletService;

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
