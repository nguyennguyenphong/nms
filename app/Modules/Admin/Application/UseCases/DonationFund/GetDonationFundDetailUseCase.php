<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\DonationFund;

use App\Modules\Admin\Application\Services\DonationFund\DonationFundService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\DonationFund as DonationFundEntity;

class GetDonationFundDetailUseCase extends BaseUseCase
{
    public function __construct(protected DonationFundService $service) {}

    public function execute(int $id): DonationFundEntity
    {
        return $this->service->findById($id);
    }
}
