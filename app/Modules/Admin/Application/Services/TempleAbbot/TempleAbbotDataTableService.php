<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleAbbot;

use App\Modules\Admin\Application\Contracts\Repositories\TempleAbbotRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\AbstractDataTableService;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\TempleAbbot\TempleAbbotViewModel;
use Illuminate\Http\Request;

class TempleAbbotDataTableService extends AbstractDataTableService
{
    public function __construct(
        private readonly TempleAbbotRepositoryInterface $repository,
        private readonly DataTableService $dataTableService,
    ) {}

    /**
     * @return array{search: string, sort_by: string, sort_dir: string, per_page: int, page: int}
     */
    public function filters(Request $request): array
    {
        $baseFilters = $this->extractBaseFilters($request, 'updated_at', 'desc');
        $search = $baseFilters['search'];

        return [
            'search' => is_string($search) ? mb_substr(trim($search), 0, 100) : '',
            'sort_by' => $baseFilters['sort_by'] !== '' ? $baseFilters['sort_by'] : 'updated_at',
            'sort_dir' => strtolower($baseFilters['sort_dir']) === 'asc' ? 'asc' : 'desc',
            'per_page' => $baseFilters['per_page'],
            'page' => $baseFilters['page'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function handle(Request $request): array
    {
        $filters = $this->filters($request);
        $paginator = $this->repository->getPaginated($filters);

        return $this->dataTableService->fromPaginator(
            $paginator,
            $this->repository->getTotalRecords(),
            fn ($entity): array => TempleAbbotViewModel::fromEntity($entity)->toArray()
        );
    }
}
