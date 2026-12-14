<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleNotificationCategory;

use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationCategoryRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\AbstractDataTableService;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Domain\Entities\TempleNotificationCategory as TempleNotificationCategoryEntity;
use App\Modules\Admin\Presentation\ViewModels\TempleNotificationCategory\TempleNotificationCategoryViewModel;
use Illuminate\Http\Request;

/**
 * Service dedicated to processing DataTable queries, sorting,
 * filtering, pagination, and structuring JSON responses for Temple Notification Categories.
 */
class TempleNotificationCategoryDataTableService extends AbstractDataTableService
{
    public function __construct(
        protected TempleNotificationCategoryRepositoryInterface $repository,
        protected DataTableService $dataTableService,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function handle(Request $request): array
    {
        $filters = $this->extractBaseFilters($request);

        $paginator = $this->repository->getPaginated($filters);
        $totalRecords = $this->repository->getStats()['total'];

        return $this->dataTableService->fromPaginator(
            $paginator,
            $totalRecords,
            fn (TempleNotificationCategoryEntity $entity): array => TempleNotificationCategoryViewModel::fromEntity($entity)->toArray()
        );
    }
}
