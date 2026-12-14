<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Donation;

use App\Modules\Admin\Application\DTOs\Donation\DonationDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\Donation\DonationService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class UpdateDonationUseCase extends BaseUseCase
{
    public function __construct(private readonly DonationService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $dto = DonationDTO::forUpdate(
            data: $data,
            id: $id,
            userId: $this->resolveAuthId(),
        );

        return $this->service->update($dto);
    }
}
