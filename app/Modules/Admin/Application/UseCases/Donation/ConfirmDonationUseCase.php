<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Donation;

use App\Modules\Admin\Application\Services\Donation\DonationService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Donation as DonationEntity;

/**
 * UseCase for immediately confirming and verifying a donation.
 */
class ConfirmDonationUseCase extends BaseUseCase
{
    public function __construct(private readonly DonationService $service) {}

    /**
     * Execute quick confirmation on a donation by its code.
     */
    public function execute(int $id, ?int $userId = null): DonationEntity
    {
        $userId ??= (app()->bound('auth') ? $this->resolveAuthId() : null) ?? 1;

        return $this->service->confirmDonation($id, $userId);
    }
}
