<?php

namespace App\Admin\Application\UseCases\CharityActivity;

use App\Admin\Domain\Entities\CharityActivity as CharityActivityEntity;
use App\Admin\Services\CharityActivity\CharityActivityService;
use Illuminate\Support\Facades\Auth;

/**
 * UseCase for updating the status of a charity activity.
 */
class UpdateCharityActivityStatusUseCase
{
    public function __construct(private readonly CharityActivityService $service) {}

    /**
     * Execute status update on a charity activity by its code.
     */
    public function execute(string $code, string $status, ?int $userId = null, ?int $version = null): CharityActivityEntity
    {
        $userId ??= (app()->bound('auth') && Auth::id()) ? (int) Auth::id() : 1;

        if ($version !== null) {
            return $this->service->updateStatus($code, $status, $userId, $version);
        }

        return $this->service->updateStatus($code, $status, $userId);
    }
}
