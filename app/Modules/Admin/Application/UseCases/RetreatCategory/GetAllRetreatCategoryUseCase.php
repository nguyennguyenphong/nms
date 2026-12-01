<?php

namespace App\Modules\Admin\Application\UseCases\RetreatCategory;

use App\Modules\Admin\Application\Services\RetreatCategory\RetreatCategoryService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAllRetreatCategoryUseCase
{
    protected RetreatCategoryService $service;

    public function __construct(RetreatCategoryService $service)
    {
        $this->service = $service;
    }

    /**
     * Execute usecase
     *
     * @return LengthAwarePaginator|array
     */
    public function execute(array $filters = [], bool $paginated = true): mixed
    {
        if ($paginated) {
            return $this->service->getPaginated($filters);
        }

        return $this->service->getAll();
    }
}
