<?php

namespace App\Admin\Application\UseCases\TempleEventCategory;

use App\Admin\Services\TempleEventCategory\TempleEventCategoryService;

class GetActiveTempleEventCategoryUseCase
{
    public function __construct(private readonly TempleEventCategoryService $service) {}

    public function execute(): int
    {
        return $this->service->getActiveTempleEventCategory();
    }
}
