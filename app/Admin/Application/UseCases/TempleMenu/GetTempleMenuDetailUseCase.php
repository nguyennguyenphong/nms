<?php

namespace App\Admin\Application\UseCases\TempleMenu;

use App\Admin\Domain\Entities\TempleMenu as TempleMenuEntity;
use App\Admin\Services\TempleMenu\TempleMenuService;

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
