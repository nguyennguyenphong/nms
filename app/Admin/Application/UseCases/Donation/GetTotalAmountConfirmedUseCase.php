<?php

namespace App\Admin\Application\UseCases\Donation;

use App\Admin\Services\Donation\DonationService;

/**
 * UseCase for aggregating the total confirmed donation revenue (in VND).
 */
class GetTotalAmountConfirmedUseCase
{
    public function __construct(private readonly DonationService $service) {}

    /**
     * Execute aggregation.
     */
    public function execute(): float
    {
        return $this->service->getTotalAmountConfirmed();
    }
}
