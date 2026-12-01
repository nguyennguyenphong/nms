<?php

namespace App\Admin\Application\UseCases\TempleEventCategory;

use App\Admin\Services\TempleEventCategory\TempleEventCategoryService;

class GetTempleEventCategoryUseCase
{
    public function __construct(private readonly TempleEventCategoryService $service) {}

    public function execute(bool $onlyActive = true): array
    {
        return $this->service->getAll($onlyActive);
    }
}
