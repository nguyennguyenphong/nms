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
        $rawSearch = $baseFilters['search'];
        $trimmedSearch = is_string($rawSearch) ? trim($rawSearch) : '';
        $search = $trimmedSearch !== '' ? $trimmedSearch : null;

        $requestedSortBy = $request->query('sortBy', $baseFilters['sort_by']);
        $requestedSortDir = $request->query('sortDir', $baseFilters['sort_dir']);
        $requestedPerPage = $request->query('perPage', $baseFilters['per_page']);

        $hasValidSort = is_string($requestedSortBy) && isset(self::SORT_COLUMN_MAP[$requestedSortBy]);
        $dbSortColumn = $hasValidSort ? self::SORT_COLUMN_MAP[$requestedSortBy] : 'updated_at';
        $camelSortKey = self::DB_TO_CAMEL_SORT[$dbSortColumn] ?? 'updatedAt';

        $sortDir = $requestedSortDir === 'asc' ? 'asc' : 'desc';
        $perPage = is_numeric($requestedPerPage) && in_array((int) $requestedPerPage, self::PER_PAGE_OPTIONS, true)
            ? (int) $requestedPerPage
            : self::DEFAULT_PER_PAGE;

        $fundId = $request->query('fundId', $request->query('fund_id'));
        $status = $request->query('status');
        $paymentMethod = $request->query('paymentMethod', $request->query('payment_method'));
        $charityActivityId = $request->query('charityActivityId', $request->query('charity_activity_id'));

        return [
            'search' => $search,
            'fundId' => is_numeric($fundId) ? (int) $fundId : null,
            'status' => is_string($status) && $status !== '' ? $status : null,
            'paymentMethod' => is_string($paymentMethod) && $paymentMethod !== '' ? $paymentMethod : null,
            'charityActivityId' => is_numeric($charityActivityId) ? (int) $charityActivityId : null,
            'fund_id' => is_numeric($fundId) ? (int) $fundId : null,
            'payment_method' => is_string($paymentMethod) && $paymentMethod !== '' ? $paymentMethod : null,
            'charity_activity_id' => is_numeric($charityActivityId) ? (int) $charityActivityId : null,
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
        $totalRecords = $this->repository->getTotalDonations();

        return $this->dataTableService->fromPaginator(
            $paginator,
            $totalRecords,
            fn ($entity) => DonationViewModel::fromEntity($entity)->toArray()
        );
    }
}
