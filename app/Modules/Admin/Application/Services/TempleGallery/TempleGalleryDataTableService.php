<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleGallery;

use App\Modules\Admin\Application\Contracts\Repositories\TempleGalleryRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\AbstractDataTableService;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Domain\Entities\TempleGallery as TempleGalleryEntity;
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
        $totalRecords = $this->repository->getStats()['total'];

        return $this->dataTableService->fromPaginator(
            $paginator,
            $totalRecords,
            fn (TempleGalleryEntity $entity): array => TempleGalleryViewModel::fromEntity($entity)->toArray()
        );
    }
}
