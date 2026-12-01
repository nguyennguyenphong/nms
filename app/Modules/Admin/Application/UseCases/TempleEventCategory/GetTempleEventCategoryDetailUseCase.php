<?php

namespace App\Modules\Admin\Application\UseCases\TempleEventCategory;

use App\Modules\Admin\Application\Services\TempleEventCategory\TempleEventCategoryService;
use App\Modules\Admin\Domain\Entities\TempleEventCategory as TempleEventCategoryEntity;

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
