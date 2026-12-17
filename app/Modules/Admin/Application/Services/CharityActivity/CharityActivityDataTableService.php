<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\CharityActivity;

use App\Modules\Admin\Application\Contracts\Repositories\CharityActivityRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\AbstractDataTableService;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\CharityActivity\CharityActivityViewModel;
use Illuminate\Http\Request;

/**
 * Enterprise service dedicated to processing Datatable queries, sorting,
 * filtering, pagination, and structuring JSON responses for Charity Activities.
 */
class CharityActivityDataTableService extends AbstractDataTableService
{
    public function __construct(
        protected CharityActivityRepositoryInterface $repository,
        protected DataTableService $dataTableService,
    ) {}

    private const SORT_COLUMN_MAP = [
        'title' => 'title',
        'slug' => 'slug',
        'type' => 'type',
        'status' => 'status',
        'targetAmount' => 'target_amount',
        'target_amount' => 'target_amount',
        'raisedAmount' => 'raised_amount',
        'raised_amount' => 'raised_amount',
        'startDate' => 'start_date',
        'start_date' => 'start_date',
        'endDate' => 'end_date',
        'end_date' => 'end_date',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    private const DB_TO_CAMEL_SORT = [
        'title' => 'title',
        'slug' => 'slug',
        'type' => 'type',
        'status' => 'status',
        'target_amount' => 'targetAmount',
        'raised_amount' => 'raisedAmount',
        'start_date' => 'startDate',
        'end_date' => 'endDate',
        'created_at' => 'createdAt',
        'updated_at' => 'updatedAt',
    ];

    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    /**
     * Resolve and sanitize pagination, search, and sorting filters from request.
     *
     * @return array{search: ?string, status: ?string, fund_id: ?int, sortBy: string, sortDir: string, perPage: int, sort_by: string, sort_dir: string, per_page: int, page: int}
     */
    public function resolveFilters(Request $request): array
    {
        $baseFilters = $this->extractBaseFilters($request, 'updatedAt', 'desc');
        $rawSearch = $baseFilters['search'];
        $trimmedSearch = is_string($rawSearch) ? trim($rawSearch) : '';
        $search = $trimmedSearch !== '' ? $trimmedSearch : null;

        $status = $request->query('status');
        $fundId = $request->query('fundId', $request->query('fund_id'));

        $requestedSortBy = $request->query('sortBy', $baseFilters['sort_by']);
        $requestedSortDir = $request->query('sortDir', $baseFilters['sort_dir']);
        $rawPerPage = $request->query('perPage');
        $requestedPerPage = is_numeric($rawPerPage) ? (int) $rawPerPage : (int) $baseFilters['per_page'];

        $hasValidSort = is_string($requestedSortBy) && isset(self::SORT_COLUMN_MAP[$requestedSortBy]);
        $dbSortColumn = $hasValidSort ? self::SORT_COLUMN_MAP[$requestedSortBy] : 'updated_at';
        $camelSortKey = self::DB_TO_CAMEL_SORT[$dbSortColumn] ?? 'updatedAt';

        $sortDir = $requestedSortDir === 'asc' ? 'asc' : 'desc';

        $perPage = is_numeric($requestedPerPage) && in_array((int) $requestedPerPage, self::PER_PAGE_OPTIONS, true)
            ? (int) $requestedPerPage
            : self::DEFAULT_PER_PAGE;

        return [
            'search' => $search,
            'status' => is_string($status) && $status !== '' ? $status : null,
            'fund_id' => is_numeric($fundId) ? (int) $fundId : null,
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
        $totalRecords = $this->repository->getTotalActivities();

        return $this->dataTableService->fromPaginator(
            $paginator,
            $totalRecords,
            fn ($entity) => CharityActivityViewModel::fromEntity($entity)->toArray()
        );
    }
}
