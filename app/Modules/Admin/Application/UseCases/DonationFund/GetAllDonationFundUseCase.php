<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\DonationFund;

use App\Modules\Admin\Application\Services\DonationFund\DonationFundService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Use case to retrieve a paginated list of donation funds based on filter parameters.
 */
class GetAllDonationFundUseCase extends BaseUseCase
{
    /**
     * Create a new GetAllDonationFundUseCase instance.
     *
     * @param  DonationFundService  $service  Domain service dependency.
     */
    public function __construct(protected DonationFundService $service) {}

    /**
     * Execute the use case.
     *
     * @param  array<string, mixed>  $filters  Query parameters for search, sorting, and pagination.
     */
    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }
}
