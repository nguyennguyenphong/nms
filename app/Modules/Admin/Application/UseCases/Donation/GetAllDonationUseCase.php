<?php

namespace App\Modules\Admin\Application\UseCases\Donation;

use App\Modules\Admin\Application\Services\Donation\DonationService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAllDonationUseCase
{
    protected DonationService $service;

    public function __construct(DonationService $service)
    {
        $this->service = $service;
    }

    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }
}
