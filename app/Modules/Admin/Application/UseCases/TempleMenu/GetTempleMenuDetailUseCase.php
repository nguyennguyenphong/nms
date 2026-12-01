<?php

namespace App\Modules\Admin\Application\UseCases\TempleMenu;

use App\Modules\Admin\Application\Services\TempleMenu\TempleMenuService;
use App\Modules\Admin\Domain\Entities\TempleMenu as TempleMenuEntity;

class GetTempleMenuDetailUseCase
{
    protected TempleMenuService $service;

    public function __construct(TempleMenuService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): TempleMenuEntity
    {
        return $this->service->findByCode($code);
    }
}
