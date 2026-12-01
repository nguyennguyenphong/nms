<?php

namespace App\Modules\Admin\Application\Services\TempleGallery;

use App\Modules\Admin\Presentation\ViewModels\TempleGallery\TempleGalleryViewModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleGalleryRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use Illuminate\Http\Request;

/**
 * Service dedicated to processing Datatable queries, sorting,
 * filtering, pagination, and structuring JSON responses for Temple Gallery.
 */
class TempleGalleryDataTableService
{
    public function __construct(
        protected TempleGalleryRepositoryInterface $repository,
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
            'category_id' => $request->query('category_id'),
            'status' => $request->query('status'),
            'sort_by' => $request->query('sort_by', 'id'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => $perPage,
            'page' => (int) $request->query('page', 1),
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
