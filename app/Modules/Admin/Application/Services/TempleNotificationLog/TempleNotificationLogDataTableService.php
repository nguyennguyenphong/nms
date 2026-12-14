<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleNotificationLog;

use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationLogRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\AbstractDataTableService;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Domain\Entities\TempleNotificationLog as TempleNotificationLogEntity;
use App\Modules\Admin\Presentation\ViewModels\TempleNotificationLog\TempleNotificationLogViewModel;
use Illuminate\Http\Request;

class TempleNotificationLogDataTableService extends AbstractDataTableService
{
    public function __construct(
        private readonly TempleNotificationLogRepositoryInterface $repository,
        private readonly DataTableService $dataTableService,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function handle(Request $request): array
    {
        $filters = array_merge($this->extractBaseFilters($request, 'updated_at', 'desc'), [
            'channel' => $request->query('channel'),
            'status' => $request->query('status'),
            'campaign_id' => $request->query('campaign_id'),
        ]);

        $paginator = $this->repository->getPaginated($filters);
        $totalRecords = $this->repository->getStats()['total'];

        return $this->dataTableService->fromPaginator(
            $paginator,
            $totalRecords,
            static fn (TempleNotificationLogEntity $entity): array => TempleNotificationLogViewModel::fromEntity($entity)->toArray()
        );
    }
}
