<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Donation;

use App\Modules\Admin\Application\DTOs\Donation\DonationDTO;
use App\Modules\Admin\Application\Services\Donation\DonationService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Donation as DonationEntity;

class CreateDonationUseCase extends BaseUseCase
{
    public function __construct(private readonly DonationService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): DonationEntity
    {
        $dto = DonationDTO::forCreate(
            data: $data,
            userId: $this->resolveAuthId(),
        );

        return $this->service->create($dto);
    }
}
