<?php

namespace App\Admin\Application\UseCases\TempleNotificationCategory;

use App\Admin\Services\TempleNotificationCategory\TempleNotificationCategoryService;

class GetTempleNotificationCategoryUseCase
{
    public function __construct(private readonly TempleNotificationCategoryService $service) {}

    public function execute(bool $onlyActive = true): array
    {
        return $this->service->getAll($onlyActive);
    }
}
