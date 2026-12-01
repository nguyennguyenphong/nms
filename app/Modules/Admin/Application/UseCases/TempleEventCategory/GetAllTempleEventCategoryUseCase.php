<?php

namespace App\Modules\Admin\Application\UseCases\TempleEventCategory;

use App\Modules\Admin\Application\Services\TempleEventCategory\TempleEventCategoryService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAllTempleEventCategoryUseCase
{
    protected TempleEventCategoryService $service;

    public function __construct(TempleEventCategoryService $service)
    {
        $this->service = $service;
    }

    public function execute(array $filters): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }
}
