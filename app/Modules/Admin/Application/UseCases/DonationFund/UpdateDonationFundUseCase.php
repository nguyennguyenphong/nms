<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\DonationFund;

use App\Modules\Admin\Application\DTOs\DonationFund\DonationFundDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\DonationFund\DonationFundService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class UpdateDonationFundUseCase extends BaseUseCase
{
    public function __construct(protected DonationFundService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $dto = DonationFundDTO::forUpdate(
            data: $data,
            id: $id,
            userId: $this->resolveAuthId()
        );

        return $this->service->update($dto);
    }
}
