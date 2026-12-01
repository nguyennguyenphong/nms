<?php

namespace App\Admin\Application\UseCases\TempleNotificationCategory;

use App\Admin\Services\TempleNotificationCategory\TempleNotificationCategoryService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAllTempleNotificationCategoryUseCase
{
    protected TempleNotificationCategoryService $service;

    public function __construct(TempleNotificationCategoryService $service)
    {
        $this->service = $service;
    }

    public function execute(array $filters): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }
}
