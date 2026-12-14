<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Permission;

use App\Modules\Admin\Application\Services\Permission\PermissionService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Permission;

class GetAllPermissionUseCase extends BaseUseCase
{
    public function __construct(
        protected PermissionService $service
    ) {}

    /**
     * @return array<int, Permission>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
