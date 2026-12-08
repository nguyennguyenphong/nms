<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\DharmaVoiceCategory;

use App\Modules\Admin\Application\Contracts\Repositories\DharmaVoiceCategoryRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\DharmaVoiceCategory\DharmaVoiceCategoryViewModel;
use Illuminate\Http\Request;

/**
 * Enterprise service dedicated to processing Datatable queries, sorting,
 * filtering, pagination, and structuring JSON responses for Dharma Voice Categories.
 */
class DharmaVoiceCategoryDataTableService
{
    public function __construct(
        protected DharmaVoiceCategoryRepositoryInterface $repository,
        protected DataTableService $dataTableService,
    ) {}

    /**
     * Handle datatable request and return structured data payload.
     *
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
            'sort_by' => $request->query('sort_by', 'updated_at'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => $perPage,
            'page' => (int) $request->query('page', 1),
        ];

        $paginator = $this->repository->getPaginated($filters);
        $totalRecords = $this->repository->getTotalCategories();

        return $this->dataTableService->fromPaginator(
            $paginator,
            $totalRecords,
            fn ($entity) => DharmaVoiceCategoryViewModel::fromEntity($entity)->toArray()
        );
    }
}
