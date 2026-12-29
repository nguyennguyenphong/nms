<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\PermissionRole;

use App\Models\RoleUser;
use App\Modules\Admin\Application\Contracts\Repositories\PermissionRoleRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Common\Application\Services\Authorization\AdminAuthorizationService;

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

        $authService = app(AdminAuthorizationService::class);
        $authService->clearCaches();

        $userIds = RoleUser::withTrashed()
            ->where('role_id', $roleId)
            ->pluck('user_id')
            ->map(static fn ($id): int => (int) $id)
            ->all();

        $authService->revokeSessionsIfUnauthorized(...$userIds);
    }
}
