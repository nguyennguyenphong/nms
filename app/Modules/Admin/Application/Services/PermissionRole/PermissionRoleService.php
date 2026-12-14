<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\PermissionRole;

use App\Modules\Admin\Application\Contracts\Repositories\PermissionRoleRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;

class PermissionRoleService extends BaseService
{
    public function __construct(
        protected PermissionRoleRepositoryInterface $repo,
    ) {}

    /**
     * @param  array<int, int>  $permissionIds
     */
    public function syncPermissions(int $roleId, array $permissionIds): void
    {
        $this->transaction(function () use ($roleId, $permissionIds): void {
            $this->repo->deleteByRole($roleId);
            $this->repo->insertMany($roleId, $permissionIds);
        });
    }
}
