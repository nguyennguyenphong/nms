<?php

namespace App\Admin\Application\UseCases\MemorialTablet;

use App\Admin\Domain\Entities\MemorialTablet;
use App\Admin\Services\MemorialTablet\MemorialTabletService;

class GetAllMemorialTabletUseCase
{
    protected MemorialTabletService $service;

    public function __construct(MemorialTabletService $service)
    {
        $this->service = $service;
    }

    /** @return MemorialTablet[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
