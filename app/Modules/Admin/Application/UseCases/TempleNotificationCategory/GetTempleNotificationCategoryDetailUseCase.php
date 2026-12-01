<?php

namespace App\Modules\Admin\Application\UseCases\TempleNotificationCategory;

use App\Modules\Admin\Application\Services\TempleNotificationCategory\TempleNotificationCategoryService;
use App\Modules\Admin\Domain\Entities\TempleNotificationCategory as TempleNotificationCategoryEntity;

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
