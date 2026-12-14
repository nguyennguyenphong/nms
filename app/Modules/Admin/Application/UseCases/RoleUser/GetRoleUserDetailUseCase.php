<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\RoleUser;

use App\Modules\Admin\Application\Services\RoleUser\RoleUserService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\RoleUser as RoleUserEntity;

class GetRoleUserDetailUseCase extends BaseUseCase
{
    public function __construct(protected RoleUserService $service) {}

    public function execute(int $id): RoleUserEntity
    {
        return $this->service->findById($id);
    }
}
