<?php

namespace App\Modules\Admin\Application\Services\Donation;

use App\Modules\Admin\Application\Contracts\Repositories\DonationRepositoryInterface;
use App\Modules\Admin\Application\Services\DataTable\DataTableService;
use App\Modules\Admin\Presentation\ViewModels\Donation\DonationViewModel;
use Illuminate\Http\Request;

/**
 * Enterprise service dedicated to processing Datatable queries, sorting,
 * filtering, pagination, and structuring JSON responses for Donations.
 */
class DonationDataTableService
{
    public function __construct(
        protected DonationRepositoryInterface $repository,
        protected DataTableService $dataTableService,
    ) {}

    /**
     * Handle datatable request and return structured data payload.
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
            'fund_id' => $request->query('fund_id'),
            'status' => $request->query('status'),
            'payment_method' => $request->query('payment_method'),
            'charity_activity_id' => $request->query('charity_activity_id'),
            'sort_by' => $request->query('sort_by', 'id'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => $perPage,
            'page' => (int) $request->query('page', 1),
        ];

        $paginator = $this->repository->getPaginated($filters);
        $totalRecords = $this->repository->getTotalDonations();

        return $this->dataTableService->fromPaginator(
            $paginator,
            $totalRecords,
            fn ($entity) => DonationViewModel::fromEntity($entity)->toArray()
        );
    }
}
