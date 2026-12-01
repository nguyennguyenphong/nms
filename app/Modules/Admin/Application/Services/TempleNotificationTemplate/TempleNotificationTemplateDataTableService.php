<?php

namespace App\Modules\Admin\Application\Services\TempleNotificationTemplate;

use App\Modules\Admin\Presentation\ViewModels\TempleNotificationTemplate\TempleNotificationTemplateViewModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationTemplateRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use Illuminate\Http\Request;

class TempleNotificationTemplateDataTableService
{
    public function __construct(
        private readonly TempleNotificationTemplateRepositoryInterface $repository,
        private readonly DataTableService $dataTableService,
    ) {}

    /**
     * Return a standard paginated datatable response for template listing.
     *
     * @return array<string, mixed>
     */
    public function handle(Request $request): array
    {
        $perPage = (int) $request->query('per_page', 10);
        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'channel' => $request->query('channel'),
            'is_active' => $request->query('is_active'),
            'sort_by' => $request->query('sort_by', 'id'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => $perPage > 0 && $perPage <= 200 ? $perPage : 10,
            'page' => max(1, (int) $request->query('page', 1)),
        ];
        $paginator = $this->repository->getPaginated($filters);

        return $this->dataTableService->fromPaginator(
            $paginator,
            $this->repository->getTotalTemplates(),
            fn ($entity) => TempleNotificationTemplateViewModel::fromEntity($entity)->toArray()
        );
    }
}
