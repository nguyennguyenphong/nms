<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\RoleUser;

use App\Modules\Admin\Application\Services\RoleUser\RoleUserService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteRoleUserUseCase extends BaseUseCase
{
    public function __construct(protected RoleUserService $service) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
