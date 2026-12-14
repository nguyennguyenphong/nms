<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\RetreatCategory;

use App\Modules\Admin\Application\Services\RetreatCategory\RetreatCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\RetreatCategory;
use Illuminate\Pagination\LengthAwarePaginator;

class GetAllRetreatCategoryUseCase extends BaseUseCase
{
    public function __construct(
        protected RetreatCategoryService $service
    ) {}

    /**
     * Execute usecase
     *
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator|array<int, RetreatCategory>
     */
    public function execute(array $filters = [], bool $paginated = true): mixed
    {
        if ($paginated) {
            return $this->service->getPaginated($filters);
        }

        return $this->service->getAll();
    }
}
