<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\ActivityLog;

use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteActivityLogUseCase extends BaseUseCase
{
    public function __construct(protected ActivityLogService $service) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
