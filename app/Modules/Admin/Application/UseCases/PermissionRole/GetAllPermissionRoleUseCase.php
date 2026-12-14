<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\PermissionRole;

use App\Modules\Admin\Application\Services\PermissionRole\PermissionRoleService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\PermissionRole;

class GetAllPermissionRoleUseCase extends BaseUseCase
{
    public function __construct(
        protected PermissionRoleService $service
    ) {}

    /**
     * @return array<int, PermissionRole>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
