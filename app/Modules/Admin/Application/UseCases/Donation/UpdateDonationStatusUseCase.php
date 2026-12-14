<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Donation;

use App\Modules\Admin\Application\Services\Donation\DonationService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Donation as DonationEntity;

/**
 * UseCase for updating the status of a donation.
 */
class UpdateDonationStatusUseCase extends BaseUseCase
{
    public function __construct(private readonly DonationService $service) {}

    /**
     * Execute status update on a donation by its code.
     */
    public function execute(int $id, string $status, ?int $userId = null, ?int $version = null): DonationEntity
    {
        $userId ??= (app()->bound('auth') ? $this->resolveAuthId() : null) ?? 1;

        if ($version !== null) {
            return $this->service->updateStatus($id, $status, $userId, $version);
        }

        return $this->service->updateStatus($id, $status, $userId);
    }
}
