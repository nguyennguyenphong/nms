<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\DonationFund;

use App\Modules\Admin\Application\DTOs\DonationFund\DonationFundDTO;
use App\Modules\Admin\Application\Services\DonationFund\DonationFundService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\DonationFund as DonationFundEntity;

class CreateDonationFundUseCase extends BaseUseCase
{
    public function __construct(protected DonationFundService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): DonationFundEntity
    {
        $dto = DonationFundDTO::forCreate(
            data: $data,
            userId: $this->resolveAuthId()
        );

        return $this->service->create($dto);
    }
}
