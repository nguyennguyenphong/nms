<?php

namespace App\Modules\Admin\Application\UseCases\DonationFund;

use App\Modules\Admin\Application\Services\DonationFund\DonationFundService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Use case to retrieve a paginated list of donation funds based on filter parameters.
 */
class GetAllDonationFundUseCase
{
    protected DonationFundService $service;

    /**
     * Create a new GetAllDonationFundUseCase instance.
     *
     * @param  DonationFundService  $service  Domain service dependency.
     */
    public function __construct(DonationFundService $service)
    {
        $this->service = $service;
    }

    /**
     * Execute the use case.
     *
     * @param  array  $filters  Query parameters for search, sorting, and pagination.
     */
    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }
}
