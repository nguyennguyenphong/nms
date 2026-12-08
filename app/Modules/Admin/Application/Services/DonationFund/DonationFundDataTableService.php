<?php

namespace App\Modules\Admin\Application\Services\DonationFund;

use App\Modules\Admin\Application\Contracts\Repositories\DonationFundRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\DonationFund\DonationFundViewModel;
use Illuminate\Http\Request;

/**
 * Enterprise service dedicated to processing Datatable queries, sorting,
 * filtering, pagination, and structuring JSON responses for Donation Funds.
 */
class DonationFundDataTableService
{
    public function __construct(
        protected DonationFundRepositoryInterface $repository,
        protected DataTableService $dataTableService,
    ) {}

    private const SORT_COLUMN_MAP = [
        'fundName' => 'fund_name',
        'fund_name' => 'fund_name',
        'slug' => 'slug',
        'goalAmount' => 'goal_amount',
        'goal_amount' => 'goal_amount',
        'raisedAmount' => 'raised_amount',
        'raised_amount' => 'raised_amount',
        'startDate' => 'start_date',
        'start_date' => 'start_date',
        'endDate' => 'end_date',
        'end_date' => 'end_date',
        'isActive' => 'is_active',
        'is_active' => 'is_active',
        'displayOrder' => 'display_order',
        'display_order' => 'display_order',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    /**
     * Handle datatable request and return structured data payload.
     *
     * @return array<string, mixed>
     */
    public function handle(Request $request): array
    {
        $perPage = (int) $request->query('perPage', $request->query('per_page', 10));
        if ($perPage <= 0 || $perPage > 200) {
            $perPage = 10;
        }

        $requestedSortBy = $request->query('sortBy', $request->query('sort_by', 'updatedAt'));
        $sortBy = is_string($requestedSortBy) && isset(self::SORT_COLUMN_MAP[$requestedSortBy])
            ? self::SORT_COLUMN_MAP[$requestedSortBy]
            : 'updated_at';
        $sortDir = $request->query('sortDir', $request->query('sort_dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $filters = [
            'search' => $request->query('search'),
            'sort_by' => $sortBy,
            'sort_dir' => $sortDir,
            'per_page' => $perPage,
            'page' => (int) $request->query('page', 1),
        ];

        $paginator = $this->repository->getPaginated($filters);
        $totalRecords = $this->repository->getTotalFunds();

        return $this->dataTableService->fromPaginator(
            $paginator,
            $totalRecords,
            fn ($entity) => DonationFundViewModel::fromEntity($entity)->toArray()
        );
    }
}
