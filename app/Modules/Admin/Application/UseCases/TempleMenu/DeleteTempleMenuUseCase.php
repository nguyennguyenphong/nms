<?php

namespace App\Modules\Admin\Application\UseCases\TempleMenu;

use App\Modules\Admin\Application\Services\TempleMenu\TempleMenuService;

class DeleteTempleMenuUseCase
{
    protected TempleMenuService $service;

    public function __construct(TempleMenuService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
