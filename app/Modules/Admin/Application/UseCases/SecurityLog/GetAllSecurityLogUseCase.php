<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\SecurityLog;

use App\Modules\Admin\Application\Services\SecurityLog\SecurityLogService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\SecurityLog;

class GetAllSecurityLogUseCase extends BaseUseCase
{
    public function __construct(protected SecurityLogService $service) {}

    /** @return array<int, SecurityLog> */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
