<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\CharityActivity;

use App\Modules\Admin\Application\Services\CharityActivity\CharityActivityService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\CharityActivity as CharityActivityEntity;

/**
 * UseCase for updating the status of a charity activity.
 */
class UpdateCharityActivityStatusUseCase extends BaseUseCase
{
    public function __construct(private readonly CharityActivityService $service) {}

    /**
     * Execute status update on a charity activity by its code.
     */
    public function execute(int $id, string $status, ?int $userId = null, ?int $version = null): CharityActivityEntity
    {
        $userId ??= (app()->bound('auth') ? $this->resolveAuthId() : null) ?? 1;

        if ($version !== null) {
            return $this->service->updateStatus($id, $status, $userId, $version);
        }

        return $this->service->updateStatus($id, $status, $userId);
    }
}
