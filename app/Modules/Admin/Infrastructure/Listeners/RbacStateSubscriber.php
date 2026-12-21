<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Listeners;

use App\Models\Model as SystemModel;
use App\Models\Permission;
use App\Models\PermissionRole;
use App\Models\Role;
use App\Models\RoleMenuPermission;
use App\Models\RoleUser;
use App\Models\TempleMenu;
use App\Models\User;
use App\Modules\Common\Application\Services\Authorization\AdminAuthorizationService;
use Illuminate\Events\Dispatcher;

/**
 * Keeps menu caches, model registry caches, and active user sessions strictly
 * synchronized whenever any RBAC or menu record changes.
 */
class RbacStateSubscriber
{
    private const WATCHED_MODELS = [
        Role::class,
        Permission::class,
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
        } elseif ($model instanceof RoleUser) {
            $authService->revokeSessionsIfUnauthorized((int) $model->user_id);
        } elseif ($model instanceof Role && (! $model->is_active || $model->deleted_at !== null)) {
            $affectedUserIds = RoleUser::withTrashed()
                ->where('role_id', $model->id)
                ->pluck('user_id')
                ->map(static fn ($id): int => (int) $id)
                ->all();

            $authService->revokeSessionsIfUnauthorized(...$affectedUserIds);
        }
    }
}
