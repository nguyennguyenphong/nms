<?php

namespace App\Modules\Admin\Application\UseCases\TempleEventCategory;

use App\Modules\Admin\Application\Services\TempleEventCategory\TempleEventCategoryService;

class GetTempleEventCategoryUseCase
{
    public function __construct(private readonly TempleEventCategoryService $service) {}

    public function execute(bool $onlyActive = true): array
    {
        return $this->service->getAll($onlyActive);
    }
}
