<?php

namespace App\Modules\Admin\Application\UseCases\Donation;

use App\Modules\Admin\Application\Services\Donation\DonationService;
use App\Modules\Admin\Domain\Entities\Donation as DonationEntity;
use Illuminate\Support\Facades\Auth;

/**
 * UseCase for updating the status of a donation.
 */
class UpdateDonationStatusUseCase
{
    public function __construct(private readonly DonationService $service) {}

    /**
     * Execute status update on a donation by its code.
     */
    public function execute(string $code, string $status, ?int $userId = null, ?int $version = null): DonationEntity
    {
        $userId ??= (app()->bound('auth') && Auth::id()) ? (int) Auth::id() : 1;

        if ($version !== null) {
            return $this->service->updateStatus($code, $status, $userId, $version);
        }

        return $this->service->updateStatus($code, $status, $userId);
    }
}
