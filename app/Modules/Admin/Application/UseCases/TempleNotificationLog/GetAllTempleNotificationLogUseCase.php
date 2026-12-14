<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNotificationLog;

use App\Modules\Admin\Application\Services\TempleNotificationLog\TempleNotificationLogService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleNotificationLog;

class GetAllTempleNotificationLogUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleNotificationLogService $service,
    ) {}

    /**
     * @return array<int, TempleNotificationLog>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
