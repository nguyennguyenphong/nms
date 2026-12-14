<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\RoleUser;

use App\Modules\Admin\Application\Services\RoleUser\RoleUserService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\RoleUser;

class GetAllRoleUserUseCase extends BaseUseCase
{
    public function __construct(protected RoleUserService $service) {}

    /** @return array<int, RoleUser> */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
