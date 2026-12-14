<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Retreat;

use App\Modules\Admin\Application\Contracts\Repositories\RetreatRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\AbstractDataTableService;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\Retreat\RetreatViewModel;
use Illuminate\Http\Request;

/**
 * Enterprise service dedicated to processing Datatable queries, sorting,
 * filtering, pagination, and structuring JSON responses for Retreats.
 */
class RetreatDataTableService extends AbstractDataTableService
{
    public function __construct(
        protected RetreatRepositoryInterface $repository,
        protected DataTableService $dataTableService,
    ) {}

    /**
     * Handle datatable request and return structured data payload.
     *
     * @return array<string, mixed>
     */
    public function handle(Request $request): array
    {
        $baseFilters = $this->extractBaseFilters($request, 'id', 'desc');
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
        $totalRecords = $this->repository->getTotalRetreats();

        return $this->dataTableService->fromPaginator(
            $paginator,
            $totalRecords,
            fn ($entity) => RetreatViewModel::fromEntity($entity)->toArray()
        );
    }
}
