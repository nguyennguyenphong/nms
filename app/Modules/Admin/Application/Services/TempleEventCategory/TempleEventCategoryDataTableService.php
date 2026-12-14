<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleEventCategory;

use App\Modules\Admin\Application\Contracts\Repositories\TempleEventCategoryRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\AbstractDataTableService;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\TempleEventCategory\TempleEventCategoryViewModel;
use Illuminate\Http\Request;

/**
 * Enterprise service dedicated to processing Datatable queries, sorting,
 * filtering, pagination, and structuring JSON responses for Temple Event Categories.
 */
class TempleEventCategoryDataTableService extends AbstractDataTableService
{
    public function __construct(
        protected TempleEventCategoryRepositoryInterface $repository,
        protected DataTableService $dataTableService,
    ) {}

    /**
     * Handle datatable request and return structured data payload.
     *
     * @return array<string, mixed>
     */
    public function handle(Request $request): array
    {
        $filters = $this->extractBaseFilters($request);

        $paginator = $this->repository->getPaginated($filters);
        $totalRecords = $this->repository->getTotalTempleEventCategory();

        return $this->dataTableService->fromPaginator(
            $paginator,
            $totalRecords,
            fn ($entity) => TempleEventCategoryViewModel::fromEntity($entity)->toArray()
        );
    }
}
