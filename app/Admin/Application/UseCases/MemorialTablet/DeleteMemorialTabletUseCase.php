<?php

namespace App\Admin\Application\UseCases\MemorialTablet;

use App\Admin\Services\MemorialTablet\MemorialTabletService;

class DeleteMemorialTabletUseCase
{
    protected MemorialTabletService $service;

    public function __construct(MemorialTabletService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
