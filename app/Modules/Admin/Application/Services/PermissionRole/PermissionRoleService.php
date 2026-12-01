<?php

namespace App\Modules\Admin\Application\Services\PermissionRole;

use App\Modules\Admin\Application\Contracts\Repositories\PermissionRoleRepositoryInterface;
use Illuminate\Support\Facades\DB;

class PermissionRoleService
{
    public function __construct(
        protected PermissionRoleRepositoryInterface $repo
    ) {}

    public function syncPermissions(int $roleId, array $permissionIds): void
    {
        DB::transaction(function () use ($roleId, $permissionIds) {
            $this->repo->deleteByRole($roleId);
            $this->repo->insertMany($roleId, $permissionIds);
        });
    }
}
