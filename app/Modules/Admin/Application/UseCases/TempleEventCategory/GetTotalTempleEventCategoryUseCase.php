<?php

namespace App\Modules\Admin\Application\UseCases\TempleEventCategory;

use App\Modules\Admin\Application\Services\TempleEventCategory\TempleEventCategoryService;

class GetTotalTempleEventCategoryUseCase
{
    public function __construct(private readonly TempleEventCategoryService $service) {}

    public function execute(): int
    {
        return $this->service->getTotalTempleEventCategory();
    }
}
