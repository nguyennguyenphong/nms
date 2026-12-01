<?php

namespace App\Modules\Admin\Application\UseCases\Donation;

use App\Modules\Admin\Application\Services\Donation\DonationService;
use App\Modules\Admin\Domain\Entities\Donation as DonationEntity;

class GetDonationDetailUseCase
{
    protected DonationService $service;

    public function __construct(DonationService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): DonationEntity
    {
        return $this->service->findById($id);
    }
}
