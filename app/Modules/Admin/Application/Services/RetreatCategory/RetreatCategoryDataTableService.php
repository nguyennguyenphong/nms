<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\RetreatCategory;

use App\Modules\Admin\Application\Contracts\Repositories\RetreatCategoryRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\AbstractDataTableService;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\RetreatCategory\RetreatCategoryViewModel;
use Illuminate\Http\Request;

/**
 * Enterprise service dedicated to processing Datatable queries, sorting,
 * filtering, pagination, and structuring JSON responses for Retreat Categories.
 */
class RetreatCategoryDataTableService extends AbstractDataTableService
{
    public function __construct(
        protected RetreatCategoryRepositoryInterface $repository,
        protected DataTableService $dataTableService,
    ) {}

    /**
     * Handle datatable request and return structured data payload.
     *
     * @return array<string, mixed>
     */
    public function handle(Request $request): array
    {
        $baseFilters = $this->extractBaseFilters($request, 'display_order', 'asc');
        $camelPerPage = $request->query('perPage');
        $perPage = is_numeric($camelPerPage) && (int) $camelPerPage > 0 && (int) $camelPerPage <= self::MAX_PER_PAGE
            ? (int) $camelPerPage
            : $baseFilters['per_page'];

        $filters = [
            'search' => $baseFilters['search'],
            'sort_by' => (string) $request->query('sortBy', $baseFilters['sort_by']),
            'sort_dir' => (string) $request->query('sortDir', $baseFilters['sort_dir']),
            'per_page' => $perPage,
            'page' => $baseFilters['page'],
        ];

        $paginator = $this->repository->getPaginated($filters);
        $totalRecords = $this->repository->getTotalRetreatCategories();

        return $this->dataTableService->fromPaginator(
            $paginator,
            $totalRecords,
            fn ($entity) => RetreatCategoryViewModel::fromEntity($entity)->toArray()
        );
    }
}
