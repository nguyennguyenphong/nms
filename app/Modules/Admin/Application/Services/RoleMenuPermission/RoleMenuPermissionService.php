<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\RoleMenuPermission;

use App\Helpers\DateTimeHelper;
use App\Models\Role;
use App\Models\RoleMenuPermission;
use App\Models\TempleMenu;
use App\Models\User;
use App\Modules\Common\Application\Services\Menu\AdminMenuService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class RoleMenuPermissionService
{
    public const SORT_MAP = [
        'roleId' => 'role_id',
        'role_id' => 'role_id',
        'menuId' => 'menu_id',
        'menu_id' => 'menu_id',
        'canView' => 'can_view',
        'can_view' => 'can_view',
        'isActive' => 'is_active',
        'is_active' => 'is_active',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    public function __construct(
        private readonly AdminMenuService $menuService,
    ) {}

    /**
     * @param  array{search: ?string, sort_by: string, sort_dir: string, per_page: int}  $filters
     */
    public function paginate(array $filters, ?User $actor): LengthAwarePaginator
    {
        $isSuperadmin = $this->isSuperadmin($actor);
        $actorRoleIds = $this->resolveActorRoleIds($actor);
        $query = RoleMenuPermission::query()
            ->with([
                'role:id,role_name,is_active',
                'menu:id,title,slug,link,guard_name,is_active',
                'creator:id,username',
                'updater:id,username',
            ])
            ->when(! $isSuperadmin, static function (Builder $builder): void {
                $builder->whereHas('role', static fn (Builder $r) => $r->where('role_name', '!=', 'superadmin'));
            });

        $this->applySearch($query, $filters['search']);
        $query->orderBy($filters['sort_by'], $filters['sort_dir'])->orderBy('id');

        return $query->paginate($filters['per_page'])
            ->through(fn (RoleMenuPermission $item): array => $this->formatRecord($item, $isSuperadmin, $actor, $actorRoleIds));
    }

    /**
     * @return array{total: int, active: int, inactive: int}
     */
    public function getStats(?User $actor): array
    {
        $isSuperadmin = $this->isSuperadmin($actor);
        $counts = RoleMenuPermission::query()
            ->when(! $isSuperadmin, static function (Builder $builder): void {
                $builder->whereHas('role', static fn (Builder $r) => $r->where('role_name', '!=', 'superadmin'));
            })
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_active = true AND can_view = true THEN 1 ELSE 0 END) as active_count')
            ->first();

        $total = (int) ($counts?->total ?? 0);
        $active = (int) ($counts?->active_count ?? 0);

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => max(0, $total - $active),
        ];
    }

    public function findById(int $id): ?RoleMenuPermission
    {
        return RoleMenuPermission::query()
            ->with([
                'role:id,role_name,is_active',
                'menu:id,title,slug,link,guard_name,is_active',
                'creator:id,username',
                'updater:id,username',
            ])
            ->whereKey($id)
            ->first();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createPermission(array $data, ?int $adminId): RoleMenuPermission
    {
        $record = DB::transaction(static function () use ($data, $adminId): RoleMenuPermission {
            $trashed = RoleMenuPermission::withTrashed()
                ->where('role_id', $data['role_id'])
                ->where('menu_id', $data['menu_id'])
                ->whereNotNull('deleted_at')
                ->first();

            $model = $trashed ?? new RoleMenuPermission;
            if ($trashed !== null) {
                $trashed->restore();
            } else {
                $model->created_by = $adminId;
            }
            $model->fill($data);
            $model->updated_by = $adminId;
            $model->save();

            return $model;
        });

        $this->menuService->clearCache();

        return $record;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updatePermission(RoleMenuPermission $record, array $data, ?int $adminId): bool
    {
        $record->fill($data);
        $changed = $record->isDirty();

        if ($changed) {
            DB::transaction(static function () use ($record, $adminId): void {
                $record->updated_by = $adminId;
                $record->save();
            });
            $this->menuService->clearCache();
        }

        return $changed;
    }

    public function deletePermission(RoleMenuPermission $record, ?int $adminId): void
    {
        DB::transaction(static function () use ($record, $adminId): void {
            $record->forceFill([
                'can_view' => false,
                'is_active' => false,
                'updated_by' => $adminId,
            ])->save();
            $record->delete();
        });

        $this->menuService->clearCache();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function resolveUpdateError(?RoleMenuPermission $record, array $data, ?User $actor): ?string
    {
        $error = $this->resolveAccessError($record, $actor);
        if ($error !== null || $record === null) {
            return $error;
        }

        $nextRoleId = (int) ($data['role_id'] ?? $record->role_id);
        $nextMenuId = (int) ($data['menu_id'] ?? $record->menu_id);
        $nextCanView = (bool) ($data['can_view'] ?? $record->can_view);
        $nextActive = (bool) ($data['is_active'] ?? $record->is_active);

        if (! $this->isSuperadmin($actor)) {
            $targetRoleName = Role::query()->whereKey($nextRoleId)->value('role_name');
            if ($targetRoleName === 'superadmin') {
                return trans('admin.roleMenuPermissions.superadminProtected');
            }
        }

        $isDisablingOrMoving = ! $nextCanView
            || ! $nextActive
            || $nextRoleId !== (int) $record->role_id
            || $nextMenuId !== (int) $record->menu_id;

        if ($isDisablingOrMoving && $this->cannotDeleteRecord($record, $actor)) {
            return trans('admin.roleMenuPermissions.cannotDisableProtectedMenu');
        }

        return null;
    }

    public function resolveAccessError(?RoleMenuPermission $record, ?User $actor): ?string
    {
        $error = null;
        if ($record === null) {
            $error = trans('admin.messages.notFound');
        } elseif ($this->isProtectedSuperadminRecord($record) && ! $this->isSuperadmin($actor)) {
            $error = trans('admin.roleMenuPermissions.superadminProtected');
        }

        return $error;
    }

    public function resolveDeleteError(?RoleMenuPermission $record, ?User $actor): ?string
    {
        $error = $this->resolveAccessError($record, $actor);
        if ($error === null && $record !== null && $this->cannotDeleteRecord($record, $actor)) {
            $error = trans('admin.roleMenuPermissions.cannotDeleteProtectedMenu');
        }

        return $error;
    }

    /**
     * @return array{
     *     roleOptions: list<array{value: string, label: string}>,
     *     menuOptions: list<array{value: string, label: string, description: string}>,
     *     protectedMenuIds: list<string>
     * }
     */
    public function formOptions(?User $actor): array
    {
        $isSuperadmin = $this->isSuperadmin($actor);

        $roles = Role::query()
            ->where('is_active', true)
            ->when(! $isSuperadmin, static fn (Builder $q) => $q->where('role_name', '!=', 'superadmin'))
            ->orderBy('role_name')
            ->get(['id', 'role_name'])
            ->map(static fn (object $r): array => ['value' => (string) $r->id, 'label' => $r->role_name])
            ->values()
            ->all();

        $menuRows = TempleMenu::query()
            ->whereIn('guard_name', ['admin', 'web'])
            ->orderBy('guard_name')
            ->orderBy('depth')
            ->orderBy('display_order')
            ->orderBy('id')
            ->get(['id', 'parent_id', 'title', 'slug', 'link', 'guard_name', 'depth']);

        $byId = $menuRows->keyBy('id');
        $protectedMenuIds = [];
        $menus = [];

        foreach ($menuRows as $menu) {
            if (AdminMenuService::isProtectedLockoutMenu($menu)) {
                $protectedMenuIds[] = (string) $menu->id;
            }
            $parent = $menu->parent_id !== null ? $byId->get($menu->parent_id) : null;
            $parentPrefix = $parent instanceof TempleMenu ? $this->extractMenuTitle($parent->title).' / ' : '';

            $menus[] = [
                'value' => (string) $menu->id,
                'label' => "[{$menu->guard_name}] ".$parentPrefix.$this->extractMenuTitle($menu->title).' ('.$menu->slug.')',
                'description' => (string) ($menu->link ?: $menu->slug),
            ];
        }

        return [
            'roleOptions' => $roles,
            'menuOptions' => $menus,
            'protectedMenuIds' => $protectedMenuIds,
        ];
    }

    /**
     * @param  list<int>|null  $actorRoleIds
     * @return array<string, mixed>
     */
    public function formatRecord(
        RoleMenuPermission $record,
        bool $canManageSuperadmin = true,
        ?User $actor = null,
        ?array $actorRoleIds = null,
    ): array {
        $protectedSuperadmin = $this->isProtectedSuperadminRecord($record);
        $isProtectedMenu = AdminMenuService::isProtectedLockoutMenu($record->menu);
        $canDelete = (! $protectedSuperadmin || $canManageSuperadmin)
            && ! $this->cannotDeleteRecord($record, $actor, $actorRoleIds);

        return [
            'id' => (int) $record->id,
            'role_id' => (string) $record->role_id,
            'role_name' => $record->role?->role_name,
            'role_url' => $record->role ? route('admin.role.show', ['id' => $record->role_id]) : null,
            'menu_id' => (string) $record->menu_id,
            'menu_title' => $record->menu ? $this->extractMenuTitle($record->menu->title) : null,
            'menu_url' => $record->menu ? route('admin.temple-menus.show', ['id' => $record->menu_id]) : null,
            'guard_name' => $record->menu?->guard_name,
            'can_view' => (bool) $record->can_view,
            'is_active' => (bool) $record->is_active,
            'is_protected_menu' => $isProtectedMenu,
            'created_at' => DateTimeHelper::formatNullableDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($record->updated_at),
            'created_by_name' => $record->creator?->username,
            'updated_by_name' => $record->updater?->username,
            'urls' => [
                'show' => route('admin.role-menu-permissions.show', ['id' => $record->id]),
                'deleteConfirmation' => $canDelete ? route('admin.role-menu-permissions.confirmDelete', ['id' => $record->id]) : null,
            ],
        ];
    }

    public function isSuperadmin(?User $user): bool
    {
        return $user !== null && $user->hasRole('superadmin');
    }

    private function isProtectedSuperadminRecord(RoleMenuPermission $record): bool
    {
        return $record->role?->role_name === 'superadmin';
    }

    /**
     * @param  list<int>|null  $actorRoleIds
     */
    private function cannotDeleteRecord(RoleMenuPermission $record, ?User $actor, ?array $actorRoleIds = null): bool
    {
        if (! AdminMenuService::isProtectedLockoutMenu($record->menu)) {
            return false;
        }

        $resolvedRoleIds = $actorRoleIds ?? $this->resolveActorRoleIds($actor);

        return $this->isProtectedSuperadminRecord($record)
            || in_array((int) $record->role_id, $resolvedRoleIds, true);
    }

    /**
     * @return list<int>
     */
    private function resolveActorRoleIds(?User $actor): array
    {
        return $actor !== null
            ? array_map('intval', $actor->roles()->pluck('role.id')->all())
            : [];
    }

    /**
     * @param  Builder<RoleMenuPermission>  $query
     */
    private function applySearch(Builder $query, ?string $search): void
    {
        if ($search === null || trim($search) === '') {
            return;
        }

        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], trim($search));
        $pattern = '%'.mb_strtolower($escaped).'%';

        $query->where(static function (Builder $sub) use ($pattern): void {
            $sub->whereHas('role', static fn (Builder $r) => $r->whereRaw('LOWER(role_name) like ?', [$pattern]))
                ->orWhereHas('menu', static fn (Builder $m) => $m->whereRaw("LOWER(COALESCE(CAST(title AS TEXT), '')) like ?", [$pattern]));
        });
    }

    private function extractMenuTitle(mixed $raw): string
    {
        $locale = app()->getLocale();
        $source = is_array($raw) ? $raw : json_decode((string) $raw, true);

        return is_array($source)
            ? (string) ($source[$locale] ?? $source['vi'] ?? reset($source) ?: '')
            : (string) $raw;
    }
}
