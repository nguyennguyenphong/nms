<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\DonationFund;

use App\Modules\Admin\Application\Services\DonationFund\DonationFundService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class GetTotalDeletedFundsUseCase extends BaseUseCase
{
    public function __construct(protected DonationFundService $service) {}

    public function execute(): int
    {
        return $this->service->getTotalDeletedFunds();
    }
}
