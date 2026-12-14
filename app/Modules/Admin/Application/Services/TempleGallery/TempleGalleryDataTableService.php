<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleGallery;

use App\Modules\Admin\Application\Contracts\Repositories\TempleGalleryRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\AbstractDataTableService;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\TempleGallery\TempleGalleryViewModel;
use Illuminate\Http\Request;

/**
 * Service dedicated to processing Datatable queries, sorting,
 * filtering, pagination, and structuring JSON responses for Temple Gallery.
 */
class TempleGalleryDataTableService extends AbstractDataTableService
{
    public function __construct(
        protected TempleGalleryRepositoryInterface $repository,
        protected DataTableService $dataTableService,
    ) {}

    /**
     * Handle datatable request and return structured data payload.
     *
     * @return array<string, mixed>
     */
    public function handle(Request $request): array
    {
        $filters = [
            ...$this->extractBaseFilters($request, 'id', 'desc'),
            'category_id' => $request->query('category_id'),
            'status' => $request->query('status'),
        ];

        $paginator = $this->repository->getPaginated($filters);
        $totalRecords = $this->repository->getTotalGalleries();

        return $this->dataTableService->fromPaginator(
            $paginator,
            $totalRecords,
            fn ($entity) => TempleGalleryViewModel::fromEntity($entity)->toArray()
        );
    }
}
