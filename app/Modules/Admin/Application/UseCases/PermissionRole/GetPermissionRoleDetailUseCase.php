<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\PermissionRole;

use App\Modules\Admin\Application\Services\PermissionRole\PermissionRoleService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\PermissionRole as PermissionRoleEntity;

class GetPermissionRoleDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected PermissionRoleService $service
    ) {}

    public function execute(int $id): PermissionRoleEntity
    {
        return $this->service->findById($id);
    }
}
