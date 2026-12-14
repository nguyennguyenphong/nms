<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNotificationLog;

use App\Modules\Admin\Application\Services\TempleNotificationLog\TempleNotificationLogService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleNotificationLog as TempleNotificationLogEntity;

class GetTempleNotificationLogDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleNotificationLogService $service,
    ) {}

    public function execute(int $id): TempleNotificationLogEntity
    {
        return $this->service->findById($id);
    }
}
