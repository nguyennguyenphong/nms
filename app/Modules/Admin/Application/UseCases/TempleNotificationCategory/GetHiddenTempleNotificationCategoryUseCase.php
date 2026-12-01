<?php

namespace App\Modules\Admin\Application\UseCases\TempleNotificationCategory;

use App\Modules\Admin\Application\Services\TempleNotificationCategory\TempleNotificationCategoryService;

class GetHiddenTempleNotificationCategoryUseCase
{
    public function __construct(private readonly TempleNotificationCategoryService $service) {}

    public function execute(): int
    {
        return $this->service->getHiddenTempleNotificationCategory();
    }
}
