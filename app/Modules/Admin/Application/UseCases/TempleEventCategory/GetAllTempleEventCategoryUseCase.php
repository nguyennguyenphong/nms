<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleEventCategory;

use App\Modules\Admin\Application\Services\TempleEventCategory\TempleEventCategoryService;
use Illuminate\Pagination\LengthAwarePaginator;

class GetAllTempleEventCategoryUseCase
{
    public function __construct(
        private readonly TempleEventCategoryService $service
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     */
    public function execute(array $filters): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }
}
