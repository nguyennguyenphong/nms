<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleScriptureCategory;

use App\Modules\Admin\Application\Services\TempleScriptureCategory\TempleScriptureCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleScriptureCategory;
use Illuminate\Pagination\LengthAwarePaginator;

class GetAllTempleScriptureCategoryUseCase extends BaseUseCase
{
    public function __construct(
        private readonly TempleScriptureCategoryService $service
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator|array<int, TempleScriptureCategory>
     */
    public function execute(array $filters = [], bool $paginated = true): LengthAwarePaginator|array
    {
        if ($paginated) {
            return $this->service->getPaginated($filters);
        }

        return $this->service->getAll();
    }
}
