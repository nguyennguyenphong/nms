<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleGallery;

use App\Modules\Admin\Application\Contracts\Repositories\TempleGalleryRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Domain\Entities\TempleGallery as TempleGalleryEntity;
use App\Modules\Admin\Presentation\ViewModels\TempleGallery\TempleGalleryViewModel;
use Illuminate\Http\Request;

class TempleGalleryDataTableService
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
        $perPage = max(1, min((int) $request->query('per_page', 10), 200));

        $filters = [
            'search' => $request->query('search'),
            'category_id' => $request->query('category_id'),
            'status' => $request->query('status'),
            'sort_by' => $request->query('sort_by', 'updated_at'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => $perPage,
            'page' => max(1, (int) $request->query('page', 1)),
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
