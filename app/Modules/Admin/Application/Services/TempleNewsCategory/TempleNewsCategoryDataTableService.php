<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleNewsCategory;

use App\Modules\Admin\Application\Contracts\Repositories\TempleNewsCategoryRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\AbstractDataTableService;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\TempleNewsCategory\TempleNewsCategoryViewModel;
use Illuminate\Http\Request;

/**
 * Enterprise service dedicated to processing Datatable queries, sorting,
 * filtering, pagination, and structuring JSON responses for Temple News Categories.
 */
class TempleNewsCategoryDataTableService extends AbstractDataTableService
{
    public function __construct(
        protected TempleNewsCategoryRepositoryInterface $repository,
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
        $totalRecords = $this->repository->getTotalTempleNewsCategory();

        return $this->dataTableService->fromPaginator(
            $paginator,
            $totalRecords,
            fn ($entity) => TempleNewsCategoryViewModel::fromEntity($entity)->toArray()
        );
    }
}
