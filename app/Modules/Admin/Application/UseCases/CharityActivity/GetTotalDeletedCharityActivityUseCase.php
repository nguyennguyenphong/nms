<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\CharityActivity;

use App\Modules\Admin\Application\Services\CharityActivity\CharityActivityService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

/**
 * UseCase to get total count of soft-deleted charity activities.
 */
class GetTotalDeletedCharityActivityUseCase extends BaseUseCase
{
    public function __construct(private readonly CharityActivityService $service) {}

    public function execute(): int
    {
        return $this->service->getTotalDeletedData();
    }
}
