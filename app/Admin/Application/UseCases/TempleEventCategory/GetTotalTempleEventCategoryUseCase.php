<?php

namespace App\Admin\Application\UseCases\TempleEventCategory;

use App\Admin\Services\TempleEventCategory\TempleEventCategoryService;

class GetTotalTempleEventCategoryUseCase
{
    public function __construct(private readonly TempleEventCategoryService $service) {}

    public function execute(): int
    {
        return $this->service->getTotalTempleEventCategory();
    }
}
