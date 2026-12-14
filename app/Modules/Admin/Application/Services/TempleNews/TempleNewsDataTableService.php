<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleNews;

use App\Modules\Admin\Application\Contracts\Repositories\TempleNewsRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\AbstractDataTableService;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\TempleNews\TempleNewsViewModel;
use Illuminate\Http\Request;

class TempleNewsDataTableService extends AbstractDataTableService
{
    public function __construct(
        protected TempleNewsRepositoryInterface $repository,
        protected DataTableService $dataTableService,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function handle(Request $request): array
    {
        $filters = array_merge($this->extractBaseFilters($request), [
            'category_id' => $request->query('category_id'),
            'status' => $request->query('status'),
            'priority_level' => $request->query('priority_level'),
        ]);

        $paginator = $this->repository->getPaginated($filters);
        $totalRecords = $this->repository->getTotalNews();

        return $this->dataTableService->fromPaginator(
            $paginator,
            $totalRecords,
            fn ($entity) => TempleNewsViewModel::fromEntity($entity)->toArray()
        );
    }
}
