<?php

namespace App\Modules\Admin\Application\UseCases\TempleEventCategory;

use App\Modules\Admin\Application\Services\TempleEventCategory\TempleEventCategoryService;

class GetInActiveTempleEventCategoryUseCase
{
    public function __construct(private readonly TempleEventCategoryService $service) {}

    public function execute(): int
    {
        return $this->service->getInActiveTempleEventCategory();
    }
}
