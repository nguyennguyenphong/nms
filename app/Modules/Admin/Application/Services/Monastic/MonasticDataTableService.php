<?php

namespace App\Modules\Admin\Application\Services\Monastic;

use App\Modules\Admin\Application\Contracts\Repositories\MonasticRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\Monastic\MonasticViewModel;
use Illuminate\Http\Request;

class MonasticDataTableService
{
    public function __construct(
        private readonly MonasticRepositoryInterface $repository,
        private readonly DataTableService $dataTableService
    ) {}

    /**
     * Normalize query parameters shared by the HTML table and JSON endpoint.
     *
     * @return array{search: string, sort_by: string, sort_dir: string, per_page: int, page: int}
     */
    public function filters(Request $request): array
    {
        $search = $request->query('search', '');
        $sortBy = $request->query('sort_by', 'display_order');
        $sortDir = $request->query('sort_dir', 'asc');
        $perPage = $request->query('per_page', 10);
        $page = $request->query('page', 1);

        return [
            'search' => is_string($search) ? mb_substr(trim($search), 0, 100) : '',
            'sort_by' => is_string($sortBy) ? $sortBy : 'display_order',
            'sort_dir' => is_string($sortDir) && strtolower($sortDir) === 'desc' ? 'desc' : 'asc',
            'per_page' => is_scalar($perPage) && (int) $perPage > 0 && (int) $perPage <= 200 ? (int) $perPage : 10,
            'page' => is_scalar($page) && (int) $page > 0 ? (int) $page : 1,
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
