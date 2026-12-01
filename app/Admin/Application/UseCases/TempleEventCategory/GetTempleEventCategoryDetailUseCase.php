<?php

namespace App\Admin\Application\UseCases\TempleEventCategory;

use App\Admin\Domain\Entities\TempleEventCategory as TempleEventCategoryEntity;
use App\Admin\Services\TempleEventCategory\TempleEventCategoryService;

class GetTempleEventCategoryDetailUseCase
{
    protected TempleEventCategoryService $service;

    public function __construct(TempleEventCategoryService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): TempleEventCategoryEntity
    {
        return $this->service->findByCode($code);
    }
}
