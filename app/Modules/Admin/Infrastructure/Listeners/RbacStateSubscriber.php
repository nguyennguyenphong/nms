<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Listeners;

use App\Models\Model as SystemModel;
use App\Models\Permission;
use App\Models\PermissionModel;
use App\Models\PermissionRole;
use App\Models\Role;
use App\Models\RoleMenuPermission;
use App\Models\RoleUser;
use App\Models\TempleMenu;
use App\Models\User;
use App\Modules\Common\Application\Services\Authorization\AdminAuthorizationService;
use Illuminate\Events\Dispatcher;
use Illuminate\Support\Facades\Schema;

/**
 * Keeps menu caches, model registry caches, and active user sessions strictly
 * synchronized in real time whenever any RBAC, model-permission, or menu record changes.
 */
class RbacStateSubscriber
{
    private const WATCHED_MODELS = [
        Role::class,
        Permission::class,
        PermissionModel::class,
        RoleUser::class,
        PermissionRole::class,
        TempleMenu::class,
        RoleMenuPermission::class,
        SystemModel::class,
        User::class,
    ];

    public function subscribe(Dispatcher $events): void
    {
        foreach (self::WATCHED_MODELS as $modelClass) {
            $events->listen("eloquent.saved: {$modelClass}", [$this, 'handleModelChanged']);
            $events->listen("eloquent.deleted: {$modelClass}", [$this, 'handleModelChanged']);
            $events->listen("eloquent.restored: {$modelClass}", [$this, 'handleModelChanged']);
        }
    }

    public function handleModelChanged(mixed $model): void
    {
        $authService = app(AdminAuthorizationService::class);
        $authService->clearCaches();

        if ($model instanceof User) {
            $model->unsetRelation('roles');
            $authService->revokeSessionsIfUnauthorized((int) $model->id);

            return;
        }

        if ($model instanceof RoleUser) {
            $userIds = array_filter([
                (int) $model->user_id,
                (int) $model->getOriginal('user_id'),
            ]);
            $authService->revokeSessionsIfUnauthorized(...$userIds);

            return;
        }

        if ($model instanceof Role) {
            if (! $model->is_active || $model->deleted_at !== null) {
                $this->revokeForRoles($authService, [(int) $model->id]);
            }

            return;
        }

        if ($model instanceof PermissionRole || $model instanceof RoleMenuPermission) {
            $roleIds = array_values(array_unique(array_filter([
                (int) $model->role_id,
                (int) $model->getOriginal('role_id'),
            ])));
            $this->revokeForRoles($authService, $roleIds);

            return;
        }

        if ($model instanceof Permission) {
            if (! $model->is_active || $model->deleted_at !== null) {
                $this->revokeForPermissions($authService, [(int) $model->id]);
            }

            return;
        }

        if ($model instanceof PermissionModel) {
            $permIds = array_values(array_unique(array_filter([
                (int) $model->permission_id,
                (int) $model->getOriginal('permission_id'),
            ])));
            $this->revokeForPermissions($authService, $permIds);

            return;
        }

        if ($model instanceof TempleMenu && (! $model->is_active || $model->deleted_at !== null)) {
            if (Schema::hasTable('role_menu_permissions')) {
                $roleIds = RoleMenuPermission::withTrashed()
                    ->where('menu_id', $model->id)
                    ->pluck('role_id')
                    ->map(static fn ($id): int => (int) $id)
                    ->all();
                $this->revokeForRoles($authService, $roleIds);
            }

            return;
        }

        if ($model instanceof SystemModel && (! $model->is_active || $model->deleted_at !== null)) {
            if (Schema::hasTable('permission_models')) {
                $permIds = PermissionModel::withTrashed()
                    ->where('model_id', $model->id)
                    ->pluck('permission_id')
                    ->map(static fn ($id): int => (int) $id)
                    ->all();
                $this->revokeForPermissions($authService, $permIds);
            }
        }
    }

    /**
     * @param  list<int>  $roleIds
     */
    private function revokeForRoles(AdminAuthorizationService $authService, array $roleIds): void
    {
        if ($roleIds === [] || ! Schema::hasTable('role_user')) {
            return;
        }

        $userIds = RoleUser::withTrashed()
            ->whereIn('role_id', $roleIds)
            ->pluck('user_id')
            ->map(static fn ($id): int => (int) $id)
            ->all();

        $authService->revokeSessionsIfUnauthorized(...$userIds);
    }

    /**
     * @param  list<int>  $permissionIds
     */
    private function revokeForPermissions(AdminAuthorizationService $authService, array $permissionIds): void
    {
        if ($permissionIds === [] || ! Schema::hasTable('permission_role')) {
            return;
        }

        $roleIds = PermissionRole::withTrashed()
            ->whereIn('permission_id', $permissionIds)
            ->pluck('role_id')
            ->map(static fn ($id): int => (int) $id)
            ->all();

        $this->revokeForRoles($authService, $roleIds);
    }
}
