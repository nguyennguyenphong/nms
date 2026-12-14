<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleNotificationCampaign;

use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationCampaignRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\AbstractDataTableService;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\TempleNotificationCampaign\TempleNotificationCampaignViewModel;
use Illuminate\Http\Request;

class TempleNotificationCampaignDataTableService extends AbstractDataTableService
{
    public function __construct(
        protected TempleNotificationCampaignRepositoryInterface $repository,
        protected DataTableService $dataTableService,
    ) {}

    /**
     * Build the standard paginated JSON payload for campaign table requests.
     *
     * @return array<string, mixed>
     */
    public function handle(Request $request): array
    {
        $filters = array_merge($this->extractBaseFilters($request, 'updated_at', 'desc'), [
            'notification_category_id' => $request->query('notification_category_id'),
            'status' => $request->query('status'),
        ]);

        $paginator = $this->repository->getPaginated($filters);

        return $this->dataTableService->fromPaginator(
            $paginator,
            $this->repository->getTotalCampaigns(),
            fn ($entity) => TempleNotificationCampaignViewModel::fromEntity($entity)->toArray()
        );
    }
}
