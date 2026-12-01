<?php

namespace App\Modules\Admin\Application\Services\TempleNotificationCampaign;

use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationCampaignRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\TempleNotificationCampaign\TempleNotificationCampaignViewModel;
use Illuminate\Http\Request;

class TempleNotificationCampaignDataTableService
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
        $perPage = (int) $request->query('per_page', 10);
        if ($perPage <= 0 || $perPage > 200) {
            $perPage = 10;
        }

        $filters = [
            'search' => $request->query('search'),
            'notification_category_id' => $request->query('notification_category_id'),
            'status' => $request->query('status'),
            'sort_by' => $request->query('sort_by', 'id'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => $perPage,
            'page' => max(1, (int) $request->query('page', 1)),
        ];

        $paginator = $this->repository->getPaginated($filters);

        return $this->dataTableService->fromPaginator(
            $paginator,
            $this->repository->getTotalCampaigns(),
            fn ($entity) => TempleNotificationCampaignViewModel::fromEntity($entity)->toArray()
        );
    }
}
