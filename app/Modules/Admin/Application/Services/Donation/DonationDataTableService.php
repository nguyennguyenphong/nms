<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Donation;

use App\Modules\Admin\Application\Contracts\Repositories\DonationRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\AbstractDataTableService;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\Donation\DonationViewModel;
use Illuminate\Http\Request;

/**
 * Enterprise service dedicated to processing Datatable queries, sorting,
 * filtering, pagination, and structuring JSON responses for Donations.
 */
class DonationDataTableService extends AbstractDataTableService
{
    public function __construct(
        protected DonationRepositoryInterface $repository,
        protected DataTableService $dataTableService,
    ) {}

    private const SORT_COLUMN_MAP = [
        'id' => 'id',
        'donorName' => 'donor_name',
        'donor_name' => 'donor_name',
        'amount' => 'amount',
        'paymentMethod' => 'payment_method',
        'payment_method' => 'payment_method',
        'status' => 'status',
        'confirmedAt' => 'confirmed_at',
        'confirmed_at' => 'confirmed_at',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    private const DB_TO_CAMEL_SORT = [
        'id' => 'id',
        'donor_name' => 'donorName',
        'amount' => 'amount',
        'payment_method' => 'paymentMethod',
        'status' => 'status',
        'confirmed_at' => 'confirmedAt',
        'created_at' => 'createdAt',
        'updated_at' => 'updatedAt',
    ];

    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    /**
     * Resolve and sanitize pagination, search, filtering, and sorting parameters.
     *
     * @return array<string, mixed>
     */
    public function resolveFilters(Request $request): array
    {
        $baseFilters = $this->extractBaseFilters($request, 'updatedAt', 'desc');
        $search = $this->resolveSearch($baseFilters['search']);
        [$dbSortColumn, $camelSortKey, $sortDir, $perPage] = $this->resolveSortAndPagination($request, $baseFilters);

        $fundId = $this->resolveOptionalIntQuery($request, 'fundId', 'fund_id');
        $status = $this->resolveOptionalStringQuery($request, 'status');
        $paymentMethod = $this->resolveOptionalStringQuery($request, 'paymentMethod', 'payment_method');
        $charityActivityId = $this->resolveOptionalIntQuery($request, 'charityActivityId', 'charity_activity_id');

        return [
            'search' => $search,
            'fundId' => $fundId,
            'status' => $status,
            'paymentMethod' => $paymentMethod,
            'charityActivityId' => $charityActivityId,
            'fund_id' => $fundId,
            'payment_method' => $paymentMethod,
            'charity_activity_id' => $charityActivityId,
            'sortBy' => $camelSortKey,
            'sortDir' => $sortDir,
            'perPage' => $perPage,
            'sort_by' => $dbSortColumn,
            'sort_dir' => $sortDir,
            'per_page' => $perPage,
            'page' => $baseFilters['page'],
        ];
    }

    private function resolveSearch(mixed $rawSearch): ?string
    {
        if (! is_string($rawSearch)) {
            return null;
        }

        $trimmed = trim($rawSearch);

        return $trimmed !== '' ? $trimmed : null;
    }

    /**
     * @param  array<string, mixed>  $baseFilters
     * @return array{0: string, 1: string, 2: string, 3: int}
     */
    private function resolveSortAndPagination(Request $request, array $baseFilters): array
    {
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

        $perPage = in_array($requestedPerPage, self::PER_PAGE_OPTIONS, true)
            ? $requestedPerPage
            : self::DEFAULT_PER_PAGE;

        return [$dbSortColumn, $camelSortKey, $sortDir, $perPage];
    }

    private function resolveOptionalIntQuery(Request $request, string $primaryKey, ?string $fallbackKey = null): ?int
    {
        $value = $request->query($primaryKey);
        if ($value === null && $fallbackKey !== null) {
            $value = $request->query($fallbackKey);
        }

        return is_numeric($value) ? (int) $value : null;
    }

    private function resolveOptionalStringQuery(Request $request, string $primaryKey, ?string $fallbackKey = null): ?string
    {
        $value = $request->query($primaryKey);
        if ($value === null && $fallbackKey !== null) {
            $value = $request->query($fallbackKey);
        }

        return is_string($value) && $value !== '' ? $value : null;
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
        $totalRecords = $this->repository->getTotalDonations();

        return $this->dataTableService->fromPaginator(
            $paginator,
            $totalRecords,
            fn ($entity) => DonationViewModel::fromEntity($entity)->toArray()
        );
    }
}
