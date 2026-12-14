<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Donation;

use App\Modules\Admin\Application\Services\Donation\DonationService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class GetTotalConfirmedDonationsUseCase extends BaseUseCase
{
    public function __construct(protected DonationService $service) {}

    public function execute(): int
    {
        return $this->service->getTotalConfirmedDonations();
    }
}
