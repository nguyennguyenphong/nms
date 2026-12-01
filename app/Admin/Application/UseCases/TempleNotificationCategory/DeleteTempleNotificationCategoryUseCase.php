<?php

namespace App\Admin\Application\UseCases\TempleNotificationCategory;

use App\Admin\Services\TempleNotificationCategory\TempleNotificationCategoryService;

class DeleteTempleNotificationCategoryUseCase
{
    protected TempleNotificationCategoryService $service;

    public function __construct(TempleNotificationCategoryService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
