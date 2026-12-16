<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\PermissionRole;

use App\Models\Permission;
use App\Models\PermissionRole;
use App\Models\Role;
use App\Modules\Admin\Presentation\Http\Requests\PermissionRole\PermissionRoleRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class PermissionRoleController extends Controller
{
    private const PER_PAGE_OPTIONS = [10, 15, 25, 50];

    private const SORT_COLUMN_MAP = [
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

        $query = PermissionRole::query()
            ->with([
                'role:id,role_name,is_active',
                'permission:id,permission_name,resource,action,is_active',
                'creator:id,username',
                'updater:id,username',
            ]);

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

        $query->orderBy($filters['sort_by'], $filters['sort_dir']);

        $permissionRoles = $query->paginate($filters['per_page'])
            ->through(fn (PermissionRole $permissionRole): array => $this->formatPermissionRole($permissionRole));

        $counts = PermissionRole::query()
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
                'list' => route('admin.permission-role.list'),
                'create' => route('admin.permission-role.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/permission-role/create', [
            'roles' => $this->getRoleOptions(),
            'permissions' => $this->getPermissionOptions(),
            'urls' => [
                'list' => route('admin.permission-role.list'),
                'store' => route('admin.permission-role.store'),
            ],
        ]);
    }

    public function store(PermissionRoleRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $adminId = Auth::guard('admin')->id();

            $trashed = PermissionRole::withTrashed()
                ->where('role_id', (int) $data['role_id'])
                ->where('permission_id', (int) $data['permission_id'])
                ->whereNotNull('deleted_at')
                ->first();

            if ($trashed !== null) {
                $trashed->restore();
                $trashed->forceFill([
                    'is_active' => (bool) $data['is_active'],
                    'updated_by' => $adminId,
                ])->save();
                $permissionRole = $trashed;
            } else {
                $permissionRole = PermissionRole::query()->create([
                    'role_id' => (int) $data['role_id'],
                    'permission_id' => (int) $data['permission_id'],
                    'is_active' => (bool) $data['is_active'],
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                ]);
            }

            return redirect()
                ->route('admin.permission-role.show', ['id' => $permissionRole->id])
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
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

        if ($permissionRole === null) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/permission-role/show', [
            'item' => $this->formatPermissionRole($permissionRole),
            'roles' => $this->getRoleOptions($permissionRole->role_id),
            'permissions' => $this->getPermissionOptions($permissionRole->permission_id),
            'urls' => [
                'list' => route('admin.permission-role.list'),
                'update' => route('admin.permission-role.update', ['id' => $id]),
                'deleteConfirmation' => route('admin.permission-role.confirmDelete', ['id' => $id]),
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

        if ($permissionRole === null) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/permission-role/delete', [
            'item' => $this->formatPermissionRole($permissionRole),
            'urls' => [
                'list' => route('admin.permission-role.list'),
                'show' => route('admin.permission-role.show', ['id' => $id]),
                'delete' => route('admin.permission-role.delete', ['id' => $id]),
            ],
        ]);
    }

    public function update(PermissionRoleRequest $request, int $id): RedirectResponse
    {
        try {
            $permissionRole = PermissionRole::query()->whereKey($id)->first();
            if ($permissionRole === null) {
                return $this->redirectIndexWithError(trans('admin.messages.notFound'));
            }

            $data = $request->validated();
            $permissionRole->fill([
                'role_id' => (int) $data['role_id'],
                'permission_id' => (int) $data['permission_id'],
                'is_active' => (bool) $data['is_active'],
            ]);

            if (! $permissionRole->isDirty()) {
                return redirect()
                    ->route('admin.permission-role.show', ['id' => $id])
                    ->with([
                        'type' => 'info',
                        'message' => trans('admin.messages.noChanges'),
                    ]);
            }

            $permissionRole->updated_by = Auth::guard('admin')->id();
            $permissionRole->save();

            return redirect()
                ->route('admin.permission-role.show', ['id' => $id])
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.updated'),
                ]);
        } catch (\Throwable $exception) {
            Log::error('Failed to update permission role assignment', ['id' => $id, 'exception' => $exception]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $permissionRole = PermissionRole::query()->whereKey($id)->first();
            if ($permissionRole === null) {
                return $this->redirectIndexWithError(trans('admin.messages.notFound'));
            }

            $permissionRole->forceFill(['updated_by' => Auth::guard('admin')->id()])->save();
            $permissionRole->delete();

            return redirect()
                ->route('admin.permission-role.list')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (\Throwable $exception) {
            Log::error('Failed to delete permission role assignment', ['id' => $id, 'exception' => $exception]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @return array<int, array{value: string, label: string, disabled: bool}>
     */
    private function getRoleOptions(?int $selectedRoleId = null): array
    {
        return Role::query()
            ->select(['id', 'role_name', 'is_active'])
            ->where(function ($query) use ($selectedRoleId): void {
                $query->where('is_active', true);
                if ($selectedRoleId !== null) {
                    $query->orWhereKey($selectedRoleId);
                }
            })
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
    private function getPermissionOptions(?int $selectedPermissionId = null): array
    {
        return Permission::query()
            ->select(['id', 'permission_name', 'resource', 'action', 'is_active'])
            ->where(function ($query) use ($selectedPermissionId): void {
                $query->where('is_active', true);
                if ($selectedPermissionId !== null) {
                    $query->orWhereKey($selectedPermissionId);
                }
            })
            ->orderBy('resource')
            ->orderBy('action')
            ->get()
            ->map(fn (Permission $permission): array => [
                'value' => (string) $permission->id,
                'label' => "{$permission->permission_name} ({$permission->resource}.{$permission->action})",
                'disabled' => ! $permission->is_active,
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function formatPermissionRole(PermissionRole $permissionRole): array
    {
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
            'created_at' => $permissionRole->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $permissionRole->updated_at?->format('Y-m-d H:i:s'),
            'created_by_name' => $permissionRole->creator?->username,
            'updated_by_name' => $permissionRole->updater?->username,
            'urls' => [
                'show' => route('admin.permission-role.show', ['id' => $permissionRole->id]),
                'deleteConfirmation' => route('admin.permission-role.confirmDelete', ['id' => $permissionRole->id]),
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
            ->route('admin.permission-role.list')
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
