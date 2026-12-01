<?php

namespace App\Admin\Application\UseCases\TempleMenu;

use App\Admin\Services\TempleMenu\TempleMenuService;

class DeleteTempleMenuUseCase
{
    protected TempleMenuService $service;

    public function __construct(TempleMenuService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
