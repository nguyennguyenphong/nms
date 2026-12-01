<?php

namespace App\Modules\Admin\Application\Services\TempleEventCategory;

use App\Modules\Admin\Presentation\ViewModels\TempleEventCategory\TempleEventCategoryViewModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleEventCategoryRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use Illuminate\Http\Request;

/**
 * Enterprise service dedicated to processing Datatable queries, sorting,
 * filtering, pagination, and structuring JSON responses for Temple Event Categories.
 */
class TempleEventCategoryDataTableService
{
    public function __construct(
        protected TempleEventCategoryRepositoryInterface $repository,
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
            'sort_by' => $request->query('sort_by', 'display_order'),
            'sort_dir' => $request->query('sort_dir', 'asc'),
            'per_page' => $perPage,
            'page' => (int) $request->query('page', 1),
        ];

        $paginator = $this->repository->getPaginated($filters);
        $totalRecords = $this->repository->getTotalTempleEventCategory();

        return $this->dataTableService->fromPaginator(
            $paginator,
            $totalRecords,
            fn ($entity) => TempleEventCategoryViewModel::fromEntity($entity)->toArray()
        );
    }
}
