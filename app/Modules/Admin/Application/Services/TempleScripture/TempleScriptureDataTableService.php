<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleScripture;

use App\Modules\Admin\Application\Contracts\Repositories\TempleScriptureRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\AbstractDataTableService;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\TempleScripture\TempleScriptureViewModel;
use Illuminate\Http\Request;

/**
 * Enterprise service dedicated to processing Datatable queries, sorting,
 * filtering, pagination, and structuring JSON responses for Temple Scriptures.
 */
class TempleScriptureDataTableService extends AbstractDataTableService
{
    public function __construct(
        protected TempleScriptureRepositoryInterface $repository,
        protected DataTableService $dataTableService,
    ) {}

    /**
     * Handle datatable request and return structured data payload.
     *
     * @return array<string, mixed>
     */
    public function handle(Request $request): array
    {
        $filters = $this->extractBaseFilters($request, 'id', 'desc');

        $paginator = $this->repository->getPaginated($filters);
        $totalRecords = $this->repository->getTotalScriptures();

        return $this->dataTableService->fromPaginator(
            $paginator,
            $totalRecords,
            fn ($entity) => TempleScriptureViewModel::fromEntity($entity)->toArray()
        );
    }
}
