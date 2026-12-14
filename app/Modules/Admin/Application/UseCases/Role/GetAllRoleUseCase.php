<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Role;

use App\Modules\Admin\Application\Services\Role\RoleService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Role;

class GetAllRoleUseCase extends BaseUseCase
{
    public function __construct(protected RoleService $service) {}

    /** @return array<int, Role> */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
