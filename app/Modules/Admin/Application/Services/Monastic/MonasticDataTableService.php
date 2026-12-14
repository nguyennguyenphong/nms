<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Monastic;

use App\Modules\Admin\Application\Contracts\Repositories\MonasticRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\AbstractDataTableService;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\Monastic\MonasticViewModel;
use Illuminate\Http\Request;

class MonasticDataTableService extends AbstractDataTableService
{
    public function __construct(
        private readonly MonasticRepositoryInterface $repository,
        private readonly DataTableService $dataTableService,
    ) {}

    /**
     * Normalize query parameters shared by the HTML table and JSON endpoint.
     *
     * @return array{search: string, sort_by: string, sort_dir: string, per_page: int, page: int}
     */
    public function filters(Request $request): array
    {
        $baseFilters = $this->extractBaseFilters($request, 'display_order', 'asc');
        $search = $baseFilters['search'];

        return [
            'search' => is_string($search) ? mb_substr(trim($search), 0, 100) : '',
            'sort_by' => $baseFilters['sort_by'] !== '' ? $baseFilters['sort_by'] : 'display_order',
            'sort_dir' => strtolower($baseFilters['sort_dir']) === 'desc' ? 'desc' : 'asc',
            'per_page' => $baseFilters['per_page'],
            'page' => $baseFilters['page'],
        ];
    }

    /**
     * Return a server-side DataTable response using the shared response format.
     *
     * @return array<string, mixed>
     */
    public function handle(Request $request): array
    {
        $filters = $this->filters($request);
        $paginator = $this->repository->getPaginated($filters);

        return $this->dataTableService->fromPaginator(
            $paginator,
            $this->repository->getTotalRecords(),
            fn ($entity) => MonasticViewModel::fromEntity($entity)->toArray()
        );
    }
}
