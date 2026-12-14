<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Donation;

use App\Modules\Admin\Application\Services\Donation\DonationService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Donation as DonationEntity;

class GetDonationDetailUseCase extends BaseUseCase
{
    public function __construct(protected DonationService $service) {}

    public function execute(int $id): DonationEntity
    {
        return $this->service->findById($id);
    }
}
