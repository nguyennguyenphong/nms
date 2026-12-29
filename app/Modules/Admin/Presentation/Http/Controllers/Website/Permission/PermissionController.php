<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Permission;

use App\Helpers\DateTimeHelper;
use App\Models\Model as SystemModel;
use App\Models\Permission;
use App\Models\PermissionRole;
use App\Modules\Admin\Presentation\Http\Requests\Permission\PermissionRequest;
use App\Modules\Common\Application\Services\Authorization\AdminAuthorizationService;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class PermissionController extends Controller
{
    private const PER_PAGE_OPTIONS = [10, 15, 25, 50];

    private const SORT_COLUMN_MAP = [
        'permissionName' => 'permission_name',
        'permission_name' => 'permission_name',
        'resource' => 'resource',
        'action' => 'action',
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

        $query = Permission::query()
            ->with(['creator:id,username', 'updater:id,username', 'roles:id,role_name']);

        if ($filters['search'] !== null) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $filters['search']);
            $likePattern = '%'.mb_strtolower($escaped).'%';
            $query->where(function ($subQuery) use ($likePattern): void {
                $subQuery->whereRaw('LOWER(permission_name) like ?', [$likePattern])
                    ->orWhereRaw('LOWER(resource) like ?', [$likePattern])
                    ->orWhereRaw('LOWER(action) like ?', [$likePattern])
                    ->orWhereRaw('LOWER(COALESCE(description, \'\')) like ?', [$likePattern]);
            });
        }

        $query->orderBy($filters['sort_by'], $filters['sort_dir']);

        $permissions = $query->paginate($filters['per_page'])
            ->through(fn (Permission $permission): array => $this->formatPermission($permission));

        $counts = Permission::query()
            ->selectRaw(
                'COUNT(*) as total, '
                .'SUM(CASE WHEN is_active = true THEN 1 ELSE 0 END) as active, '
                .'SUM(CASE WHEN is_active = false THEN 1 ELSE 0 END) as inactive'
            )
            ->first();

        return Inertia::render('admin/permission/index', [
            'permissions' => $permissions,
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'totalPermissions' => (int) ($counts?->total ?? 0),
            'activePermissions' => (int) ($counts?->active ?? 0),
            'inactivePermissions' => (int) ($counts?->inactive ?? 0),
            'perPageOptions' => self::PER_PAGE_OPTIONS,
            'urls' => [
                'list' => route('admin.permission.index'),
                'create' => route('admin.permission.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        $options = $this->resolveFormOptions();

        return Inertia::render('admin/permission/create', [
            'resources' => $options['resources'],
            'actions' => $options['actions'],
            'existingActionsByResource' => $options['existingActionsByResource'],
            'urls' => [
                'list' => route('admin.permission.index'),
                'store' => route('admin.permission.store'),
            ],
        ]);
    }

    public function store(PermissionRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $adminId = Auth::guard('admin')->id();

            $permission = DB::transaction(function () use ($data, $adminId): Permission {
                $trashed = Permission::withTrashed()
                    ->where('resource', $data['resource'])
                    ->where('action', $data['action'])
                    ->whereNotNull('deleted_at')
                    ->first();

                if ($trashed !== null) {
                    $trashed->restore();
                    $trashed->forceFill([
                        'permission_name' => $data['permission_name'],
                        'description' => $data['description'] ?? null,
                        'is_active' => (bool) $data['is_active'],
                        'updated_by' => $adminId,
                    ])->save();

                    return $trashed;
                }

                return Permission::query()->create([
                    'permission_name' => $data['permission_name'],
                    'resource' => $data['resource'],
                    'action' => $data['action'],
                    'description' => $data['description'] ?? null,
                    'is_active' => (bool) $data['is_active'],
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                ]);
            });

            return redirect()
                ->route('admin.permission.show', ['id' => $permission->id])
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (\Throwable $exception) {
            Log::error('Failed to create permission', ['exception' => $exception]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $permission = Permission::query()
            ->with(['creator:id,username', 'updater:id,username', 'roles:id,role_name'])
            ->whereKey($id)
            ->first();

        if ($permission === null) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        }

        $options = $this->resolveFormOptions($permission);
        $formatted = $this->formatPermission($permission);

        return Inertia::render('admin/permission/show', [
            'item' => $formatted,
            'resources' => $options['resources'],
            'actions' => $options['actions'],
            'existingActionsByResource' => $options['existingActionsByResource'],
            'urls' => [
                'list' => route('admin.permission.index'),
                'update' => route('admin.permission.update', ['id' => $id]),
                'deleteConfirmation' => $formatted['urls']['deleteConfirmation'],
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $permission = Permission::query()
            ->with(['creator:id,username', 'updater:id,username', 'roles:id,role_name'])
            ->whereKey($id)
            ->first();

        $guardError = $this->resolveDeleteGuardError($permission, false);
        if ($guardError !== null || $permission === null) {
            return $this->redirectIndexWithError($guardError ?? trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/permission/delete', [
            'item' => $this->formatPermission($permission),
            'urls' => [
                'list' => route('admin.permission.index'),
                'show' => route('admin.permission.show', ['id' => $id]),
                'delete' => route('admin.permission.delete', ['id' => $id]),
            ],
        ]);
    }

    public function update(PermissionRequest $request, int $id): RedirectResponse
    {
        try {
            $permission = Permission::query()->whereKey($id)->first();
            $data = $request->validated();
            $guardError = $this->resolveUpdateGuardError($permission, $data);

            if ($permission === null) {
                $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
            } elseif ($guardError !== null) {
                $response = $this->redirectBackWithError($guardError);
            } elseif ($this->hasTrashedResourceActionConflict($permission, $data)) {
                $response = redirect()
                    ->back()
                    ->withInput()
                    ->withErrors(['action' => trans('admin.permission.validation.resourceActionUnique')]);
            } else {
                $response = $this->performPermissionUpdate($permission, $data);
            }

            return $response;
        } catch (\Throwable $exception) {
            Log::error('Failed to update permission', ['id' => $id, 'exception' => $exception]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $permission = Permission::query()->whereKey($id)->first();
            $guardError = $this->resolveDeleteGuardError($permission, true);

            if ($permission === null) {
                $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
            } elseif ($guardError !== null) {
                $response = $this->redirectBackWithError($guardError);
            } else {
                DB::transaction(function () use ($permission): void {
                    $permission->forceFill([
                        'is_active' => false,
                        'updated_by' => Auth::guard('admin')->id(),
                    ])->save();
                    $permission->delete();
                });

                $response = redirect()
                    ->route('admin.permission.index')
                    ->with(['type' => 'success', 'message' => trans('admin.messages.deleted')]);
            }

            return $response;
        } catch (\Throwable $exception) {
            Log::error('Failed to delete permission', ['id' => $id, 'exception' => $exception]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function hasTrashedResourceActionConflict(Permission $permission, array $data): bool
    {
        $aliases = AdminAuthorizationService::expandResourceAliases((string) $data['resource']);

        return Permission::withTrashed()
            ->whereIn('resource', $aliases)
            ->where('action', $data['action'])
            ->where('id', '!=', $permission->id)
            ->whereNotNull('deleted_at')
            ->exists();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function performPermissionUpdate(Permission $permission, array $data): RedirectResponse
    {
        $permission->fill([
            'permission_name' => $data['permission_name'],
            'resource' => $data['resource'],
            'action' => $data['action'],
            'description' => $data['description'] ?? null,
            'is_active' => (bool) $data['is_active'],
        ]);

        $changed = $permission->isDirty();
        if ($changed) {
            DB::transaction(function () use ($permission): void {
                $permission->updated_by = Auth::guard('admin')->id();
                $permission->save();
            });
        }

        return redirect()
            ->route('admin.permission.show', ['id' => $permission->id])
            ->with([
                'type' => $changed ? 'success' : 'info',
                'message' => $changed ? trans('admin.messages.updated') : trans('admin.messages.noChanges'),
            ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function resolveUpdateGuardError(?Permission $permission, array $data): ?string
    {
        if ($permission === null) {
            return trans('admin.messages.notFound');
        }

        if (AdminAuthorizationService::isCoreGovernancePermission($permission->resource, $permission->action)) {
            $mutatingTarget = (string) $data['resource'] !== (string) $permission->resource
                || (string) $data['action'] !== (string) $permission->action;

            if (! (bool) $data['is_active'] || $mutatingTarget) {
                return trans('admin.permission.messages.cannotDeleteCorePermission');
            }
        }

        return null;
    }

    private function resolveDeleteGuardError(?Permission $permission, bool $checkAssignedRoles): ?string
    {
        $error = null;
        if ($permission === null) {
            $error = trans('admin.messages.notFound');
        } elseif (AdminAuthorizationService::isCoreGovernancePermission($permission->resource, $permission->action)) {
            $error = trans('admin.permission.messages.cannotDeleteCorePermission');
        } elseif ($checkAssignedRoles && PermissionRole::query()->where('permission_id', $permission->id)->where('is_active', true)->exists()) {
            $error = trans('admin.permission.messages.cannotDeleteAssigned');
        }

        return $error;
    }

    /**
     * @return array<string, mixed>
     */
    private function formatPermission(Permission $permission): array
    {
        $isCoreProtected = AdminAuthorizationService::isCoreGovernancePermission($permission->resource, $permission->action);

        return [
            'id' => $permission->id,
            'permission_name' => $permission->permission_name,
            'resource' => $permission->resource,
            'action' => $permission->action,
            'description' => $permission->description,
            'is_active' => (bool) $permission->is_active,
            'is_core_protected' => $isCoreProtected,
            'roles' => $permission->roles
                ->map(static fn ($role): array => [
                    'id' => (int) $role->id,
                    'role_name' => (string) $role->role_name,
                    'show_url' => route('admin.role.show', ['id' => $role->id]),
                ])
                ->values()
                ->all(),
            'created_at' => DateTimeHelper::formatNullableDateTime($permission->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($permission->updated_at),
            'created_by_name' => $permission->creator?->username,
            'updated_by_name' => $permission->updater?->username,
            'urls' => [
                'show' => route('admin.permission.show', ['id' => $permission->id]),
                'deleteConfirmation' => $isCoreProtected ? null : route('admin.permission.confirmDelete', ['id' => $permission->id]),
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

    /**
     * @return array{
     *     resources: list<array{value: string, label: string}>,
     *     actions: list<array{value: string, label: string}>,
     *     existingActionsByResource: array<string, list<string>>
     * }
     */
    private function resolveFormOptions(?Permission $permission = null): array
    {
        $tableNames = SystemModel::query()
            ->where('is_active', true)
            ->whereNotNull('table_name')
            ->where('table_name', '!=', '')
            ->orderBy('table_name')
            ->pluck('table_name')
            ->map(static fn ($tableName): string => (string) $tableName)
            ->unique()
            ->values()
            ->all();

        if ($permission !== null && filled($permission->resource) && ! in_array($permission->resource, $tableNames, true)) {
            array_unshift($tableNames, $permission->resource);
        }

        $resources = array_map(
            static fn (string $tableName): array => [
                'value' => $tableName,
                'label' => $tableName,
            ],
            $tableNames,
        );

        $standardActions = ['create', 'read', 'update', 'delete'];
        $actions = array_map(
            static fn (string $action): array => [
                'value' => $action,
                'label' => trans("admin.permission.actionOptions.{$action}"),
            ],
            $standardActions,
        );

        if ($permission !== null && filled($permission->action) && ! in_array($permission->action, $standardActions, true)) {
            array_unshift($actions, [
                'value' => $permission->action,
                'label' => $permission->action,
            ]);
        }

        $rawRows = Permission::query()
            ->when($permission !== null, static fn ($query) => $query->where('id', '!=', $permission->id))
            ->get(['resource', 'action']);

        $existingActionsByResource = [];
        foreach ($rawRows as $row) {
            foreach (AdminAuthorizationService::expandResourceAliases((string) $row->resource) as $alias) {
                $existingActionsByResource[$alias] ??= [];
                if (! in_array((string) $row->action, $existingActionsByResource[$alias], true)) {
                    $existingActionsByResource[$alias][] = (string) $row->action;
                }
            }
        }

        return [
            'resources' => $resources,
            'actions' => $actions,
            'existingActionsByResource' => $existingActionsByResource,
        ];
    }

    private function redirectIndexWithError(string $message): RedirectResponse
    {
        return redirect()
            ->route('admin.permission.index')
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
