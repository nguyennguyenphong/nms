<?php

namespace App\Admin\Application\UseCases\TempleNotificationCategory;

use App\Admin\Services\TempleNotificationCategory\TempleNotificationCategoryService;

class GetInActiveTempleNotificationCategoryUseCase
{
    public function __construct(private readonly TempleNotificationCategoryService $service) {}

    public function execute(): int
    {
        return $this->service->getInActiveTempleNotificationCategory();
    }
}
