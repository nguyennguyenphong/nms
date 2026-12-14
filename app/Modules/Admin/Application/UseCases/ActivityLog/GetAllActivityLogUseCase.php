<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\ActivityLog;

use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\ActivityLog;

class GetAllActivityLogUseCase extends BaseUseCase
{
    public function __construct(protected ActivityLogService $service) {}

    /**
     * @return array<int, ActivityLog>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
