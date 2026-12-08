<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleScriptureCategory;

use App\Modules\Admin\Application\Contracts\Repositories\TempleScriptureCategoryRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\TempleScriptureCategory\TempleScriptureCategoryViewModel;
use Illuminate\Http\Request;

/**
 * Service dedicated to processing DataTable queries for Temple Scripture Categories.
 */
class TempleScriptureCategoryDataTableService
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
        $perPage = (int) $request->query('per_page', 10);
        if ($perPage <= 0 || $perPage > 200) {
            $perPage = 10;
        }

        $filters = [
            'search' => $request->query('search'),
            'sort_by' => $request->query('sort_by', 'updated_at'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => $perPage,
            'page' => (int) $request->query('page', 1),
        ];

        $paginator = $this->repository->getPaginated($filters);
        $totalRecords = $this->repository->getTotalCategories();

        return $this->dataTableService->fromPaginator(
            $paginator,
            $totalRecords,
            fn ($entity): array => TempleScriptureCategoryViewModel::fromEntity($entity)->toArray()
        );
    }
}
