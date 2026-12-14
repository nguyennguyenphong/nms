<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Permission;

use App\Modules\Admin\Application\Services\Permission\PermissionService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Permission as PermissionEntity;

class GetPermissionDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected PermissionService $service
    ) {}

    public function execute(int $id): PermissionEntity
    {
        return $this->service->findById($id);
    }
}
