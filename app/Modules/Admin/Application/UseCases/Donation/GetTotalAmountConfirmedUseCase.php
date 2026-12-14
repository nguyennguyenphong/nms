<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Donation;

use App\Modules\Admin\Application\Services\Donation\DonationService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

/**
 * UseCase for aggregating the total confirmed donation revenue (in VND).
 */
class GetTotalAmountConfirmedUseCase extends BaseUseCase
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
