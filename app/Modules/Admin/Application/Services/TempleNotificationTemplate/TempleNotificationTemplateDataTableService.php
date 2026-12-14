<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleNotificationTemplate;

use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationTemplateRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\AbstractDataTableService;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\TempleNotificationTemplate\TempleNotificationTemplateViewModel;
use Illuminate\Http\Request;

class TempleNotificationTemplateDataTableService extends AbstractDataTableService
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
        $filters = array_merge($this->extractBaseFilters($request, 'updated_at', 'desc'), [
            'search' => trim((string) $request->query('search', '')),
            'channel' => $request->query('channel'),
            'is_active' => $request->query('is_active'),
        ]);
        $paginator = $this->repository->getPaginated($filters);

        return $this->dataTableService->fromPaginator(
            $paginator,
            $this->repository->getTotalTemplates(),
            fn ($entity) => TempleNotificationTemplateViewModel::fromEntity($entity)->toArray()
        );
    }
}
