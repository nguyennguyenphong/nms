<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\DonationFund;

use App\Modules\Admin\Application\Contracts\Repositories\DonationFundRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\AbstractDataTableService;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\DonationFund\DonationFundViewModel;
use Illuminate\Http\Request;

/**
 * Enterprise service dedicated to processing Datatable queries, sorting,
 * filtering, pagination, and structuring JSON responses for Donation Funds.
 */
class DonationFundDataTableService extends AbstractDataTableService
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

    private const DB_TO_CAMEL_SORT = [
        'fund_name' => 'fundName',
        'slug' => 'slug',
        'goal_amount' => 'goalAmount',
        'raised_amount' => 'raisedAmount',
        'start_date' => 'startDate',
        'end_date' => 'endDate',
        'is_active' => 'isActive',
        'display_order' => 'displayOrder',
        'created_at' => 'createdAt',
        'updated_at' => 'updatedAt',
    ];

    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    /**
     * Resolve and sanitize pagination, search, and sorting filters from request.
     *
     * @return array{search: ?string, sortBy: string, sortDir: string, perPage: int, sort_by: string, sort_dir: string, per_page: int, page: int}
     */
    public function resolveFilters(Request $request): array
    {
        $baseFilters = $this->extractBaseFilters($request, 'updatedAt', 'desc');
        $rawSearch = $baseFilters['search'];
        $trimmedSearch = is_string($rawSearch) ? trim($rawSearch) : '';
        $search = $trimmedSearch !== '' ? $trimmedSearch : null;

        $requestedSortBy = $request->query('sortBy', $baseFilters['sort_by']);
        $requestedSortDir = $request->query('sortDir', $baseFilters['sort_dir']);
        $rawPerPage = $request->query('perPage');
        $requestedPerPage = is_scalar($rawPerPage) && ! is_bool($rawPerPage)
            ? (int) $rawPerPage
            : (int) $baseFilters['per_page'];

        $hasValidSort = is_string($requestedSortBy) && isset(self::SORT_COLUMN_MAP[$requestedSortBy]);
        $dbSortColumn = $hasValidSort ? self::SORT_COLUMN_MAP[$requestedSortBy] : 'updated_at';
        $camelSortKey = self::DB_TO_CAMEL_SORT[$dbSortColumn] ?? 'updatedAt';

        $sortDir = $requestedSortDir === 'asc' ? 'asc' : 'desc';

        $perPage = is_numeric($requestedPerPage) && in_array((int) $requestedPerPage, self::PER_PAGE_OPTIONS, true)
            ? (int) $requestedPerPage
            : self::DEFAULT_PER_PAGE;

        return [
            'search' => $search,
            'sortBy' => $camelSortKey,
            'sortDir' => $sortDir,
            'perPage' => $perPage,
            'sort_by' => $dbSortColumn,
            'sort_dir' => $sortDir,
            'per_page' => $perPage,
            'page' => $baseFilters['page'],
        ];
    }

    /**
     * Handle datatable request and return structured data payload.
     *
     * @return array<string, mixed>
     */
    public function handle(Request $request): array
    {
        $filters = $this->resolveFilters($request);

        $paginator = $this->repository->getPaginated($filters);
        $totalRecords = $this->repository->getTotalFunds();

        return $this->dataTableService->fromPaginator(
            $paginator,
            $totalRecords,
            fn ($entity) => DonationFundViewModel::fromEntity($entity)->toArray()
        );
    }
}
