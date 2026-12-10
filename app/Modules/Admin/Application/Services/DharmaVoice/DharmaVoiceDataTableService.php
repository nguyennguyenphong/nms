<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\DharmaVoice;

use App\Modules\Admin\Application\Contracts\Repositories\DharmaVoiceRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\DharmaVoice\DharmaVoiceViewModel;
use Illuminate\Http\Request;

/**
 * Service dedicated to processing DataTable queries for Dharma Voices.
 */
class DharmaVoiceDataTableService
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
        $perPage = (int) $request->query('per_page', 10);
        if ($perPage <= 0 || $perPage > 200) {
            $perPage = 10;
        }

        $filters = [
            'search' => $request->query('search'),
            'category_id' => $request->query('category_id'),
            'status' => $request->query('status'),
            'type' => $request->query('type'),
            'sort_by' => $request->query('sort_by', 'updated_at'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => $perPage,
            'page' => (int) $request->query('page', 1),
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
