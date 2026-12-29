<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\PermissionRole;

use App\Helpers\DateTimeHelper;
use App\Models\Permission;
use App\Models\PermissionRole;
use App\Models\Role;
use App\Models\User;
use App\Modules\Admin\Presentation\Http\Requests\PermissionRole\PermissionRoleRequest;
use App\Modules\Common\Application\Services\Authorization\AdminAuthorizationService;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class PermissionRoleController extends Controller
{
    private const PER_PAGE_OPTIONS = [10, 15, 25, 50];

    private const SORT_COLUMN_MAP = [
        'roleName' => 'role_name',
        'role_name' => 'role_name',
        'permissionName' => 'permission_name',
        'permission_name' => 'permission_name',
        'isActive' => 'is_active',
        'is_active' => 'is_active',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    public function index(Request $request): Response
    {
        $filters = $this->resolveFilters($request);

        $actor = Auth::guard('admin')->user();
        $isSuperadmin = $actor instanceof User && $actor->hasRole('superadmin');

        $query = PermissionRole::query()
            ->with([
                'role:id,role_name,is_active',
                'permission:id,permission_name,resource,action,is_active',
                'creator:id,username',
                'updater:id,username',
            ])
            ->when(! $isSuperadmin, static function ($builder): void {
                $builder->whereHas('role', static fn ($r) => $r->where('role_name', '!=', 'superadmin'));
            });

        if ($filters['search'] !== null) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $filters['search']);
            $likePattern = '%'.mb_strtolower($escaped).'%';
            $query->where(function ($subQuery) use ($likePattern): void {
                $subQuery->whereHas('role', function ($roleQuery) use ($likePattern): void {
                    $roleQuery->whereRaw('LOWER(role_name) like ?', [$likePattern]);
                })->orWhereHas('permission', function ($permQuery) use ($likePattern): void {
                    $permQuery->whereRaw('LOWER(permission_name) like ?', [$likePattern])
                        ->orWhereRaw('LOWER(resource) like ?', [$likePattern])
                        ->orWhereRaw('LOWER(action) like ?', [$likePattern]);
                });
            });
        }

        if ($filters['sort_by'] === 'role_name') {
            $query->orderBy(
                Role::query()->select('role_name')->whereColumn('role.id', 'permission_role.role_id')->limit(1),
                $filters['sort_dir'],
            );
        } elseif ($filters['sort_by'] === 'permission_name') {
            $query->orderBy(
                Permission::query()->select('permission_name')->whereColumn('permissions.id', 'permission_role.permission_id')->limit(1),
                $filters['sort_dir'],
            );
        } else {
            $query->orderBy($filters['sort_by'], $filters['sort_dir']);
        }

        $permissionRoles = $query->paginate($filters['per_page'])
            ->through(fn (PermissionRole $permissionRole): array => $this->formatPermissionRole($permissionRole));

        $counts = PermissionRole::query()
            ->when(! $isSuperadmin, static function ($builder): void {
                $builder->whereHas('role', static fn ($r) => $r->where('role_name', '!=', 'superadmin'));
            })
            ->selectRaw(
                'COUNT(*) as total, '
                .'SUM(CASE WHEN is_active = true THEN 1 ELSE 0 END) as active, '
                .'SUM(CASE WHEN is_active = false THEN 1 ELSE 0 END) as inactive'
            )
            ->first();

        return Inertia::render('admin/permission-role/index', [
            'permissionRoles' => $permissionRoles,
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'totalAssignments' => (int) ($counts?->total ?? 0),
            'activeAssignments' => (int) ($counts?->active ?? 0),
            'inactiveAssignments' => (int) ($counts?->inactive ?? 0),
            'perPageOptions' => self::PER_PAGE_OPTIONS,
            'urls' => [
                'list' => route('admin.permission-role.index'),
                'create' => route('admin.permission-role.create'),
            ],
        ]);
    }

    public function searchPermissions(Request $request): JsonResponse
    {
        $rawSearch = $request->query('search');
        $search = is_string($rawSearch) ? trim($rawSearch) : '';

        $rawSelected = $request->query('selectedPermissionId');
        $selectedPermissionId = is_numeric($rawSelected) ? (int) $rawSelected : null;

        $rawRoleId = $request->query('roleId');
        $roleId = is_numeric($rawRoleId) ? (int) $rawRoleId : null;

        $rawExcludeId = $request->query('excludeId');
        $excludeId = is_numeric($rawExcludeId) ? (int) $rawExcludeId : null;

        return response()->json([
            'data' => $this->queryPermissionOptions(
                search: $search !== '' ? $search : null,
                selectedPermissionId: $selectedPermissionId,
                roleId: $roleId,
                excludeId: $excludeId,
            ),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/permission-role/create', [
            'roles' => $this->getRoleOptions(),
            'permissions' => $this->queryPermissionOptions(),
            'urls' => [
                'list' => route('admin.permission-role.index'),
                'store' => route('admin.permission-role.store'),
                'searchPermissions' => route('admin.permission-role.permissions.search'),
            ],
        ]);
    }

    public function store(PermissionRoleRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $roleId = (int) $data['role_id'];
            $permissionId = (int) $data['permission_id'];
            $isActive = (bool) $data['is_active'];

            if (! $this->canManageRoleAssignment($roleId)) {
                $response = $this->redirectBackWithError(trans('admin.permissionRole.messages.onlySuperadminCanManageSuperadmin'));
            } else {
                $adminId = Auth::guard('admin')->id();
                $permissionRole = DB::transaction(function () use ($roleId, $permissionId, $isActive, $adminId): PermissionRole {
                    $trashed = PermissionRole::withTrashed()
                        ->where('role_id', $roleId)
                        ->where('permission_id', $permissionId)
                        ->whereNotNull('deleted_at')
                        ->first();

                    if ($trashed !== null) {
                        $trashed->restore();
                        $trashed->forceFill([
                            'is_active' => $isActive,
                            'updated_by' => $adminId,
                        ])->save();

                        return $trashed;
                    }

                    return PermissionRole::query()->create([
                        'role_id' => $roleId,
                        'permission_id' => $permissionId,
                        'is_active' => $isActive,
                        'created_by' => $adminId,
                        'updated_by' => $adminId,
                    ]);
                });

                $response = redirect()
                    ->route('admin.permission-role.show', ['id' => $permissionRole->id])
                    ->with(['type' => 'success', 'message' => trans('admin.messages.created')]);
            }

            return $response;
        } catch (\Throwable $exception) {
            Log::error('Failed to create permission role assignment', ['exception' => $exception]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $permissionRole = PermissionRole::query()
            ->with([
                'role:id,role_name,is_active',
                'permission:id,permission_name,resource,action,is_active',
                'creator:id,username',
                'updater:id,username',
            ])
            ->whereKey($id)
            ->first();

        if ($permissionRole === null || ! $this->canManageRoleAssignment((int) $permissionRole->role_id)) {
            $errorMsg = $permissionRole === null
                ? trans('admin.messages.notFound')
                : trans('admin.permissionRole.messages.onlySuperadminCanManageSuperadmin');

            return $this->redirectIndexWithError($errorMsg);
        }

        $formatted = $this->formatPermissionRole($permissionRole);

        return Inertia::render('admin/permission-role/show', [
            'item' => $formatted,
            'roles' => $this->getRoleOptions($permissionRole->role_id),
            'permissions' => $this->queryPermissionOptions(
                selectedPermissionId: $permissionRole->permission_id,
                roleId: $permissionRole->role_id,
                excludeId: $permissionRole->id,
            ),
            'urls' => [
                'list' => route('admin.permission-role.index'),
                'update' => route('admin.permission-role.update', ['id' => $id]),
                'deleteConfirmation' => $formatted['urls']['deleteConfirmation'],
                'searchPermissions' => route('admin.permission-role.permissions.search'),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $permissionRole = PermissionRole::query()
            ->with([
                'role:id,role_name,is_active',
                'permission:id,permission_name,resource,action,is_active',
                'creator:id,username',
                'updater:id,username',
            ])
            ->whereKey($id)
            ->first();

        $guardError = $this->resolveDeleteGuardError($permissionRole);
        if ($guardError !== null || $permissionRole === null) {
            return $permissionRole === null
                ? $this->redirectIndexWithError(trans('admin.messages.notFound'))
                : $this->redirectBackWithError($guardError);
        }

        return Inertia::render('admin/permission-role/delete', [
            'item' => $this->formatPermissionRole($permissionRole),
            'urls' => [
                'list' => route('admin.permission-role.index'),
                'show' => route('admin.permission-role.show', ['id' => $id]),
                'delete' => route('admin.permission-role.delete', ['id' => $id]),
            ],
        ]);
    }

    public function update(PermissionRoleRequest $request, int $id): RedirectResponse
    {
        try {
            $permissionRole = PermissionRole::query()
                ->with(['role:id,role_name', 'permission:id,resource,action'])
                ->whereKey($id)
                ->first();
            $data = $request->validated();
            $guardError = $this->resolveUpdateGuardError($permissionRole, $data);

            if ($permissionRole === null) {
                $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
            } elseif ($guardError !== null) {
                $response = $this->redirectBackWithError($guardError);
            } elseif ($this->hasTrashedAssignmentConflict($permissionRole, $data)) {
                $response = redirect()
                    ->back()
                    ->withInput()
                    ->withErrors(['permission_id' => trans('admin.permissionRole.validation.uniqueAssignment')]);
            } else {
                $response = $this->performPermissionRoleUpdate($permissionRole, $data);
            }

            return $response;
        } catch (\Throwable $exception) {
            Log::error('Failed to update permission role assignment', ['id' => $id, 'exception' => $exception]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $permissionRole = PermissionRole::query()
                ->with(['role:id,role_name', 'permission:id,resource,action'])
                ->whereKey($id)
                ->first();
            $guardError = $this->resolveDeleteGuardError($permissionRole);

            if ($permissionRole === null) {
                $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
            } elseif ($guardError !== null) {
                $response = $this->redirectBackWithError($guardError);
            } else {
                DB::transaction(function () use ($permissionRole): void {
                    $permissionRole->forceFill([
                        'is_active' => false,
                        'updated_by' => Auth::guard('admin')->id(),
                    ])->save();
                    $permissionRole->delete();
                });

                $response = redirect()
                    ->route('admin.permission-role.index')
                    ->with(['type' => 'success', 'message' => trans('admin.messages.deleted')]);
            }

            return $response;
        } catch (\Throwable $exception) {
            Log::error('Failed to delete permission role assignment', ['id' => $id, 'exception' => $exception]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function hasTrashedAssignmentConflict(PermissionRole $permissionRole, array $data): bool
    {
        return PermissionRole::withTrashed()
            ->where('role_id', (int) $data['role_id'])
            ->where('permission_id', (int) $data['permission_id'])
            ->where('id', '!=', $permissionRole->id)
            ->whereNotNull('deleted_at')
            ->exists();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function performPermissionRoleUpdate(PermissionRole $permissionRole, array $data): RedirectResponse
    {
        $permissionRole->fill([
            'role_id' => (int) $data['role_id'],
            'permission_id' => (int) $data['permission_id'],
            'is_active' => (bool) $data['is_active'],
        ]);

        $changed = $permissionRole->isDirty();
        if ($changed) {
            DB::transaction(function () use ($permissionRole): void {
                $permissionRole->updated_by = Auth::guard('admin')->id();
                $permissionRole->save();
            });
        }

        return redirect()
            ->route('admin.permission-role.show', ['id' => $permissionRole->id])
            ->with([
                'type' => $changed ? 'success' : 'info',
                'message' => $changed ? trans('admin.messages.updated') : trans('admin.messages.noChanges'),
            ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function resolveUpdateGuardError(?PermissionRole $permissionRole, array $data): ?string
    {
        $error = null;
        if ($permissionRole === null) {
            return trans('admin.messages.notFound');
        }

        $nextRoleId = (int) $data['role_id'];
        $nextPermissionId = (int) $data['permission_id'];
        $nextActive = (bool) $data['is_active'];

        if (! $this->canManageRoleAssignment((int) $permissionRole->role_id, $nextRoleId)) {
            $error = trans('admin.permissionRole.messages.onlySuperadminCanManageSuperadmin');
        } elseif ($this->wouldLockOutActorManagementPermission($permissionRole, $nextActive, $nextRoleId, $nextPermissionId)) {
            $error = trans('admin.permissionRole.messages.cannotRevokeOwnManagementPermission');
        }

        return $error;
    }

    private function resolveDeleteGuardError(?PermissionRole $permissionRole): ?string
    {
        $error = null;
        if ($permissionRole === null) {
            $error = trans('admin.messages.notFound');
        } elseif (! $this->canManageRoleAssignment((int) $permissionRole->role_id)) {
            $error = trans('admin.permissionRole.messages.onlySuperadminCanManageSuperadmin');
        } elseif ($this->wouldLockOutActorManagementPermission($permissionRole, false, (int) $permissionRole->role_id, (int) $permissionRole->permission_id)) {
            $error = trans('admin.permissionRole.messages.cannotRevokeOwnManagementPermission');
        }

        return $error;
    }

    /**
     * @return array<int, array{value: string, label: string, disabled: bool}>
     */
    private function getRoleOptions(?int $selectedRoleId = null): array
    {
        $actor = Auth::guard('admin')->user();
        $isSuperadmin = $actor instanceof User && $actor->hasRole('superadmin');

        return Role::query()
            ->select(['id', 'role_name', 'is_active'])
            ->where(function ($query) use ($selectedRoleId): void {
                $query->where('is_active', true);
                if ($selectedRoleId !== null) {
                    $query->orWhereKey($selectedRoleId);
                }
            })
            ->when(! $isSuperadmin, static fn ($query) => $query->where('role_name', '!=', 'superadmin'))
            ->orderBy('role_name')
            ->get()
            ->map(fn (Role $role): array => [
                'value' => (string) $role->id,
                'label' => $role->role_name,
                'disabled' => ! $role->is_active,
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{value: string, label: string, disabled: bool}>
     */
    private function queryPermissionOptions(
        ?string $search = null,
        ?int $selectedPermissionId = null,
        ?int $roleId = null,
        ?int $excludeId = null,
    ): array {
        $query = Permission::query()
            ->select(['id', 'permission_name', 'resource', 'action', 'is_active'])
            ->where(function ($subQuery) use ($selectedPermissionId): void {
                $subQuery->where('is_active', true);
                if ($selectedPermissionId !== null) {
                    $subQuery->orWhereKey($selectedPermissionId);
                }
            })
            ->orderBy('resource')
            ->orderBy('action');

        if ($search !== null && $search !== '') {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $pattern = '%'.mb_strtolower($escaped).'%';

            $query->where(function ($subQuery) use ($pattern): void {
                $subQuery->whereRaw('LOWER(permission_name) like ?', [$pattern])
                    ->orWhereRaw('LOWER(resource) like ?', [$pattern])
                    ->orWhereRaw('LOWER(action) like ?', [$pattern]);
            });
        }

        $permissions = $query->get();

        if ($selectedPermissionId !== null && ! $permissions->contains('id', $selectedPermissionId)) {
            $selectedPermission = Permission::query()
                ->select(['id', 'permission_name', 'resource', 'action', 'is_active'])
                ->whereKey($selectedPermissionId)
                ->first();

            if ($selectedPermission !== null) {
                $permissions->prepend($selectedPermission);
            }
        }

        $assignedPermissionIds = [];
        $assignedResourceActions = [];
        if ($roleId !== null) {
            $existingAssignments = PermissionRole::query()
                ->with('permission:id,resource,action')
                ->where('role_id', $roleId)
                ->when($excludeId !== null, static fn ($q) => $q->where('id', '!=', $excludeId))
                ->get(['id', 'permission_id']);

            foreach ($existingAssignments as $assignment) {
                $assignedPermissionIds[(int) $assignment->permission_id] = true;
                if ($assignment->permission !== null) {
                    foreach (AdminAuthorizationService::expandResourceAliases($assignment->permission->resource) as $alias) {
                        $assignedResourceActions["{$alias}.{$assignment->permission->action}"] = true;
                    }
                }
            }
        }

        return $permissions
            ->map(static function (Permission $permission) use ($assignedPermissionIds, $assignedResourceActions): array {
                $key = "{$permission->resource}.{$permission->action}";
                $alreadyAssigned = isset($assignedPermissionIds[(int) $permission->id])
                    || isset($assignedResourceActions[$key]);

                $baseLabel = "{$permission->permission_name} ({$permission->resource}.{$permission->action})";

                return [
                    'value' => (string) $permission->id,
                    'label' => $alreadyAssigned
                        ? "{$baseLabel} (".trans('admin.permissionRole.alreadyAssigned').')'
                        : $baseLabel,
                    'disabled' => ! $permission->is_active || $alreadyAssigned,
                ];
            })
            ->values()
            ->all();
    }

    private function canManageRoleAssignment(int ...$roleIds): bool
    {
        $actor = Auth::guard('admin')->user();
        $isSuperadmin = $actor instanceof User && $actor->hasRole('superadmin');
        $superadminRoleId = $isSuperadmin ? null : Role::query()->where('role_name', 'superadmin')->value('id');

        return $isSuperadmin || $superadminRoleId === null || ! in_array((int) $superadminRoleId, $roleIds, true);
    }

    private function wouldLockOutActorManagementPermission(
        PermissionRole $permissionRole,
        bool $nextActive,
        int $nextRoleId,
        int $nextPermissionId,
    ): bool {
        $stillSameActive = $nextActive
            && $nextRoleId === (int) $permissionRole->role_id
            && $nextPermissionId === (int) $permissionRole->permission_id;

        $permission = $permissionRole->permission;
        $isCorePerm = ! $stillSameActive
            && $permission !== null
            && AdminAuthorizationService::isCoreGovernancePermission($permission->resource, $permission->action);

        if (! $isCorePerm) {
            return false;
        }

        $aliases = AdminAuthorizationService::expandResourceAliases($permission->resource);
        $isSuperadminRole = ($permissionRole->role?->role_name ?? Role::query()->whereKey($permissionRole->role_id)->value('role_name')) === 'superadmin';
        $actor = Auth::guard('admin')->user();
        $actorRoleIds = $actor instanceof User
            ? $actor->roles()->pluck('role.id')->map(static fn ($id): int => (int) $id)->all()
            : [];

        $checkRoleIds = $isSuperadminRole
            ? [(int) $permissionRole->role_id]
            : (in_array((int) $permissionRole->role_id, $actorRoleIds, true) ? $actorRoleIds : []);

        return $checkRoleIds !== [] && ! PermissionRole::query()
            ->whereIn('role_id', $checkRoleIds)
            ->where('id', '!=', $permissionRole->id)
            ->where('is_active', true)
            ->whereHas('permission', static function ($query) use ($aliases, $permission): void {
                $query->whereIn('resource', $aliases)
                    ->where('action', $permission->action)
                    ->where('is_active', true);
            })
            ->exists();
    }

    /**
     * @return array<string, mixed>
     */
    private function formatPermissionRole(PermissionRole $permissionRole): array
    {
        $isProtected = $this->wouldLockOutActorManagementPermission(
            $permissionRole,
            false,
            (int) $permissionRole->role_id,
            (int) $permissionRole->permission_id,
        );
        $canDelete = ! $isProtected && $this->canManageRoleAssignment((int) $permissionRole->role_id);

        return [
            'id' => $permissionRole->id,
            'role_id' => $permissionRole->role_id,
            'permission_id' => $permissionRole->permission_id,
            'role_name' => $permissionRole->role?->role_name,
            'role_show_url' => $permissionRole->role_id
                ? route('admin.role.show', ['id' => $permissionRole->role_id])
                : null,
            'permission_name' => $permissionRole->permission?->permission_name,
            'permission_show_url' => $permissionRole->permission_id
                ? route('admin.permission.show', ['id' => $permissionRole->permission_id])
                : null,
            'permission_resource' => $permissionRole->permission?->resource,
            'permission_action' => $permissionRole->permission?->action,
            'is_active' => (bool) $permissionRole->is_active,
            'is_protected_lockout' => $isProtected,
            'created_at' => DateTimeHelper::formatNullableDateTime($permissionRole->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($permissionRole->updated_at),
            'created_by_name' => $permissionRole->creator?->username,
            'updated_by_name' => $permissionRole->updater?->username,
            'urls' => [
                'show' => route('admin.permission-role.show', ['id' => $permissionRole->id]),
                'deleteConfirmation' => $canDelete ? route('admin.permission-role.confirmDelete', ['id' => $permissionRole->id]) : null,
            ],
        ];
    }

    /**
     * @return array{search: ?string, sortBy: string, sortDir: string, perPage: int, sort_by: string, sort_dir: string, per_page: int, page: int}
     */
    private function resolveFilters(Request $request): array
    {
        $rawSearch = $request->query('search');
        $trimmedSearch = is_string($rawSearch) ? trim($rawSearch) : '';
        $search = $trimmedSearch !== '' ? $trimmedSearch : null;

        $requestedSortBy = $request->query('sortBy', $request->query('sort_by', 'updatedAt'));
        $sortByKey = is_string($requestedSortBy) && array_key_exists($requestedSortBy, self::SORT_COLUMN_MAP)
            ? $requestedSortBy
            : 'updatedAt';
        $sortColumn = self::SORT_COLUMN_MAP[$sortByKey];

        $requestedSortDir = strtolower((string) $request->query('sortDir', $request->query('sort_dir', 'desc')));
        $sortDir = in_array($requestedSortDir, ['asc', 'desc'], true) ? $requestedSortDir : 'desc';

        $requestedPerPage = (int) $request->query('perPage', $request->query('per_page', self::PER_PAGE_OPTIONS[0]));
        $perPage = in_array($requestedPerPage, self::PER_PAGE_OPTIONS, true) ? $requestedPerPage : self::PER_PAGE_OPTIONS[0];

        return [
            'search' => $search,
            'sortBy' => $sortByKey,
            'sortDir' => $sortDir,
            'perPage' => $perPage,
            'sort_by' => $sortColumn,
            'sort_dir' => $sortDir,
            'per_page' => $perPage,
            'page' => max(1, (int) $request->query('page', 1)),
        ];
    }

    private function redirectIndexWithError(string $message): RedirectResponse
    {
        return redirect()
            ->route('admin.permission-role.index')
            ->with([
                'type' => 'error',
                'message' => $message,
            ]);
    }

    private function redirectBackWithError(string $message): RedirectResponse
    {
        return redirect()
            ->back()
            ->with([
                'type' => 'error',
                'message' => $message,
            ]);
    }
}
