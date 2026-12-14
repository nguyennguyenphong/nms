<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Role;

use App\Modules\Admin\Application\Services\Role\RoleService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteRoleUseCase extends BaseUseCase
{
    public function __construct(protected RoleService $service) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
