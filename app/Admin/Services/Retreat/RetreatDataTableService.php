<?php

namespace App\Admin\Services\Retreat;

use App\Admin\Presentation\ViewModels\Retreat\RetreatViewModel;
use App\Admin\Repositories\Contracts\RetreatRepositoryInterface;
use App\Admin\Services\DataTable\DataTableService;
use Illuminate\Http\Request;

/**
 * Enterprise service dedicated to processing Datatable queries, sorting,
 * filtering, pagination, and structuring JSON responses for Retreats.
 */
class RetreatDataTableService
{
    public function __construct(
        protected RetreatRepositoryInterface $repository,
        protected DataTableService $dataTableService,
    ) {}

    /**
     * Handle datatable request and return structured data payload.
     *
     * @param  Request  $request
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
            'sort_by' => $request->query('sort_by', 'id'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => $perPage,
            'page' => (int) $request->query('page', 1),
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
