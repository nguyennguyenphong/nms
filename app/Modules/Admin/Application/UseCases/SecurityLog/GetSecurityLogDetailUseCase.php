<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\SecurityLog;

use App\Modules\Admin\Application\Services\SecurityLog\SecurityLogService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\SecurityLog as SecurityLogEntity;

class GetSecurityLogDetailUseCase extends BaseUseCase
{
    public function __construct(protected SecurityLogService $service) {}

    public function execute(int $id): SecurityLogEntity
    {
        return $this->service->findById($id);
    }
}
