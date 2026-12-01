<?php

namespace App\Admin\Application\UseCases\TempleNotificationCategory;

use App\Admin\Domain\Entities\TempleNotificationCategory as TempleNotificationCategoryEntity;
use App\Admin\Services\TempleNotificationCategory\TempleNotificationCategoryService;

class GetTempleNotificationCategoryDetailUseCase
{
    protected TempleNotificationCategoryService $service;

    public function __construct(TempleNotificationCategoryService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): TempleNotificationCategoryEntity
    {
        return $this->service->findByCode($code);
    }
}
