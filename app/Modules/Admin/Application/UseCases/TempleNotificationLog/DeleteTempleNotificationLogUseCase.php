<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNotificationLog;

use App\Modules\Admin\Application\Services\TempleNotificationLog\TempleNotificationLogService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteTempleNotificationLogUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleNotificationLogService $service,
    ) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
