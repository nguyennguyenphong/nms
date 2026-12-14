<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\DharmaVoice;

use App\Modules\Admin\Application\Contracts\Repositories\DharmaVoiceRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\AbstractDataTableService;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\DharmaVoice\DharmaVoiceViewModel;
use Illuminate\Http\Request;

/**
 * Service dedicated to processing DataTable queries for Dharma Voices.
 */
class DharmaVoiceDataTableService extends AbstractDataTableService
{
    public function __construct(
        protected DharmaVoiceRepositoryInterface $repository,
        protected DataTableService $dataTableService,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function handle(Request $request): array
    {
        $baseFilters = $this->extractBaseFilters($request);

        $filters = [
            ...$baseFilters,
            'category_id' => $request->query('category_id'),
            'status' => $request->query('status'),
            'type' => $request->query('type'),
        ];

        $paginator = $this->repository->getPaginated($filters);
        $totalRecords = $this->repository->getTotalVoices();

        return $this->dataTableService->fromPaginator(
            $paginator,
            $totalRecords,
            fn ($entity): array => DharmaVoiceViewModel::fromEntity($entity)->toArray()
        );
    }
}
