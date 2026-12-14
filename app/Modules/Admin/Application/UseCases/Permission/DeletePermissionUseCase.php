<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Permission;

use App\Modules\Admin\Application\Services\Permission\PermissionService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeletePermissionUseCase extends BaseUseCase
{
    public function __construct(
        protected PermissionService $service
    ) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
