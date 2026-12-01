<?php

namespace App\Modules\Admin\Application\UseCases\TempleNotificationCategory;

use App\Modules\Admin\Application\Services\TempleNotificationCategory\TempleNotificationCategoryService;

class GetTempleNotificationCategoryUseCase
{
    public function __construct(private readonly TempleNotificationCategoryService $service) {}

    public function execute(bool $onlyActive = true): array
    {
        return $this->service->getAll($onlyActive);
    }
}
