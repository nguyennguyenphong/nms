<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleScriptureCategory;

use App\Modules\Admin\Application\Contracts\Repositories\TempleScriptureCategoryRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\AbstractDataTableService;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\TempleScriptureCategory\TempleScriptureCategoryViewModel;
use Illuminate\Http\Request;

/**
 * Service dedicated to processing DataTable queries for Temple Scripture Categories.
 */
class TempleScriptureCategoryDataTableService extends AbstractDataTableService
{
    public function __construct(
        protected TempleScriptureCategoryRepositoryInterface $repository,
        protected DataTableService $dataTableService,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function handle(Request $request): array
    {
        $filters = $this->extractBaseFilters($request);

        $paginator = $this->repository->getPaginated($filters);
        $totalRecords = $this->repository->getTotalCategories();

        return $this->dataTableService->fromPaginator(
            $paginator,
            $totalRecords,
            fn ($entity): array => TempleScriptureCategoryViewModel::fromEntity($entity)->toArray()
        );
    }
}
