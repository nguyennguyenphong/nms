<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleGalleryCategory;

use App\Modules\Admin\Application\Contracts\Repositories\TempleGalleryCategoryRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\AbstractDataTableService;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\TempleGalleryCategory\TempleGalleryCategoryViewModel;
use Illuminate\Http\Request;

class TempleGalleryCategoryDataTableService extends AbstractDataTableService
{
    public function __construct(
        protected TempleGalleryCategoryRepositoryInterface $repository,
        protected DataTableService $dataTableService,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function handle(Request $request): array
    {
        $filters = [
            ...$this->extractBaseFilters($request),
            'is_active' => $request->query('is_active'),
            'parent_id' => $request->query('parent_id'),
        ];

        $paginator = $this->repository->getPaginated($filters);
        $totalRecords = $this->repository->getTotalCategories();

        return $this->dataTableService->fromPaginator(
            $paginator,
            $totalRecords,
            fn ($entity) => TempleGalleryCategoryViewModel::fromEntity($entity)->toArray()
        );
    }
}
