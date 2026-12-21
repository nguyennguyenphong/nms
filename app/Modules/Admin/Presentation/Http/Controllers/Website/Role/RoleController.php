<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Role;

use App\Helpers\DateTimeHelper;
use App\Models\Role;
use App\Models\RoleUser;
use App\Models\User;
use App\Modules\Admin\Presentation\Http\Requests\Role\RoleRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class RoleController extends Controller
{
    private const PER_PAGE_OPTIONS = [10, 15, 25, 50];

    private const SORT_COLUMN_MAP = [
        'roleName' => 'role_name',
        'role_name' => 'role_name',
        'isSystem' => 'is_system',
        'is_system' => 'is_system',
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

        $query = Role::query()
            ->with(['creator:id,username', 'updater:id,username'])
            ->withCount(['users', 'permissions']);

        if ($filters['search'] !== null) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $filters['search']);
            $likePattern = '%'.mb_strtolower($escaped).'%';
            $query->where(function ($subQuery) use ($likePattern): void {
                $subQuery->whereRaw('LOWER(role_name) like ?', [$likePattern])
                    ->orWhereRaw('LOWER(COALESCE(description, \'\')) like ?', [$likePattern]);
            });
        }

        $query->orderBy($filters['sort_by'], $filters['sort_dir']);

        $roles = $query->paginate($filters['per_page'])
            ->through(fn (Role $role): array => $this->formatRole($role));

        $counts = Role::query()
            ->selectRaw(
                'COUNT(*) as total, '
                .'SUM(CASE WHEN is_active = true THEN 1 ELSE 0 END) as active, '
                .'SUM(CASE WHEN is_active = false THEN 1 ELSE 0 END) as inactive, '
                .'SUM(CASE WHEN is_system = true THEN 1 ELSE 0 END) as system_count'
            )
            ->first();

        return Inertia::render('admin/role/index', [
            'roles' => $roles,
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'totalRoles' => (int) ($counts?->total ?? 0),
            'activeRoles' => (int) ($counts?->active ?? 0),
            'inactiveRoles' => (int) ($counts?->inactive ?? 0),
            'systemRoles' => (int) ($counts?->system_count ?? 0),
            'perPageOptions' => self::PER_PAGE_OPTIONS,
            'urls' => [
                'list' => route('admin.role.index'),
                'create' => route('admin.role.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/role/create', [
            'urls' => [
                'list' => route('admin.role.index'),
                'store' => route('admin.role.store'),
            ],
        ]);
    }

    public function store(RoleRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $actor = Auth::guard('admin')->user();
            $isSuperadmin = $actor instanceof User && $actor->hasRole('superadmin');
            $adminId = Auth::guard('admin')->id();

            $role = DB::transaction(function () use ($data, $isSuperadmin, $adminId): Role {
                $trashed = Role::withTrashed()
                    ->whereRaw('LOWER(role_name) = ?', [mb_strtolower((string) $data['role_name'])])
                    ->whereNotNull('deleted_at')
                    ->first();

                if ($trashed !== null) {
                    $trashed->restore();
                    $trashed->forceFill([
                        'role_name' => $data['role_name'],
                        'description' => $data['description'] ?? null,
                        'is_system' => $isSuperadmin && (bool) ($data['is_system'] ?? false),
                        'is_active' => (bool) $data['is_active'],
                        'updated_by' => $adminId,
                    ])->save();

                    return $trashed;
                }

                return Role::query()->create([
                    'role_name' => $data['role_name'],
                    'description' => $data['description'] ?? null,
                    'is_system' => $isSuperadmin && (bool) ($data['is_system'] ?? false),
                    'is_active' => (bool) $data['is_active'],
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                ]);
            });

            return redirect()
                ->route('admin.role.show', ['id' => $role->id])
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (\Throwable $exception) {
            Log::error('Failed to create role', ['exception' => $exception]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $role = Role::query()
            ->with(['creator:id,username', 'updater:id,username'])
            ->withCount(['users', 'permissions'])
            ->whereKey($id)
            ->first();

        if ($role === null) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/role/show', [
            'item' => $this->formatRole($role),
            'urls' => [
                'list' => route('admin.role.index'),
                'update' => route('admin.role.update', ['id' => $id]),
                'deleteConfirmation' => $role->is_system
                    ? null
                    : route('admin.role.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $role = Role::query()
            ->with(['creator:id,username', 'updater:id,username'])
            ->withCount(['users', 'permissions'])
            ->whereKey($id)
            ->first();

        $guardError = $this->resolveDeleteGuardError($role);
        if ($guardError !== null || $role === null) {
            return $this->redirectIndexWithError($guardError ?? trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/role/delete', [
            'item' => $this->formatRole($role),
            'urls' => [
                'list' => route('admin.role.index'),
                'show' => route('admin.role.show', ['id' => $id]),
                'delete' => route('admin.role.delete', ['id' => $id]),
            ],
        ]);
    }

    public function update(RoleRequest $request, int $id): RedirectResponse
    {
        try {
            $role = Role::query()->whereKey($id)->first();
            $data = $request->validated();
            $guardError = $this->resolveUpdateGuardError($role, $data);

            if ($role === null) {
                $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
            } elseif ($guardError !== null) {
                $response = $this->redirectBackWithError($guardError);
            } else {
                $response = $this->performRoleUpdate($role, $data);
            }

            return $response;
        } catch (\Throwable $exception) {
            Log::error('Failed to update role', ['id' => $id, 'exception' => $exception]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $role = Role::query()->whereKey($id)->first();
            $guardError = $this->resolveDeleteGuardError($role, true);

            if ($role === null) {
                $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
            } elseif ($guardError !== null) {
                $response = $this->redirectBackWithError($guardError);
            } else {
                DB::transaction(function () use ($role): void {
                    $role->forceFill([
                        'is_active' => false,
                        'updated_by' => Auth::guard('admin')->id(),
                    ])->save();
                    $role->delete();
                });

                $response = redirect()
                    ->route('admin.role.index')
                    ->with(['type' => 'success', 'message' => trans('admin.messages.deleted')]);
            }

            return $response;
        } catch (\Throwable $exception) {
            Log::error('Failed to delete role', ['id' => $id, 'exception' => $exception]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function performRoleUpdate(Role $role, array $data): RedirectResponse
    {
        $actor = Auth::guard('admin')->user();
        $isSuperadmin = $actor instanceof User && $actor->hasRole('superadmin');

        $role->fill([
            'role_name' => $data['role_name'],
            'description' => $data['description'] ?? null,
            'is_system' => $role->is_system ? true : ($isSuperadmin && (bool) ($data['is_system'] ?? false)),
            'is_active' => (bool) $data['is_active'],
        ]);

        $changed = $role->isDirty();
        if ($changed) {
            DB::transaction(function () use ($role): void {
                $role->updated_by = Auth::guard('admin')->id();
                $role->save();
            });
        }

        return redirect()
            ->route('admin.role.show', ['id' => $role->id])
            ->with([
                'type' => $changed ? 'success' : 'info',
                'message' => $changed ? trans('admin.messages.updated') : trans('admin.messages.noChanges'),
            ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function resolveUpdateGuardError(?Role $role, array $data): ?string
    {
        $error = null;
        $actor = Auth::guard('admin')->user();
        $isSuperadmin = $actor instanceof User && $actor->hasRole('superadmin');

        if ($role === null) {
            $error = trans('admin.messages.notFound');
        } elseif ($role->role_name === 'superadmin' && ! $isSuperadmin) {
            $error = trans('admin.role.messages.onlySuperadminCanManageSuperadmin');
        } elseif ($role->is_system && (! (bool) $data['is_active'] || $data['role_name'] !== $role->role_name)) {
            $error = trans('admin.role.messages.cannotModifySystem');
        } elseif (! (bool) $data['is_active'] && $this->isActorsSoleActiveRole($role, $actor)) {
            $error = trans('admin.role.messages.cannotDeactivateOwnRole');
        }

        return $error;
    }

    private function resolveDeleteGuardError(?Role $role, bool $checkActiveUsers = false): ?string
    {
        $error = null;
        $actor = Auth::guard('admin')->user();
        $isSuperadmin = $actor instanceof User && $actor->hasRole('superadmin');

        if ($role === null) {
            $error = trans('admin.messages.notFound');
        } elseif ($role->role_name === 'superadmin' && ! $isSuperadmin) {
            $error = trans('admin.role.messages.onlySuperadminCanManageSuperadmin');
        } elseif ($role->is_system) {
            $error = trans('admin.role.messages.cannotDeleteSystem');
        } elseif ($checkActiveUsers && RoleUser::query()->where('role_id', $role->id)->where('is_active', true)->whereNull('revoked_at')->exists()) {
            $error = trans('admin.role.messages.cannotDeleteAssigned');
        }

        return $error;
    }

    private function isActorsSoleActiveRole(Role $role, mixed $actor): bool
    {
        if (! $actor instanceof User) {
            return false;
        }

        $activeRoleIds = $actor->roles()->pluck('role.id')->map(static fn ($id): int => (int) $id)->all();

        return in_array((int) $role->id, $activeRoleIds, true) && count($activeRoleIds) <= 1;
    }

    /**
     * @return array<string, mixed>
     */
    private function formatRole(Role $role): array
    {
        return [
            'id' => $role->id,
            'role_name' => $role->role_name,
            'description' => $role->description,
            'is_system' => (bool) $role->is_system,
            'is_active' => (bool) $role->is_active,
            'users_count' => (int) ($role->users_count ?? 0),
            'permissions_count' => (int) ($role->permissions_count ?? 0),
            'created_at' => DateTimeHelper::formatNullableDateTime($role->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($role->updated_at),
            'created_by_name' => $role->creator?->username,
            'updated_by_name' => $role->updater?->username,
            'urls' => [
                'show' => route('admin.role.show', ['id' => $role->id]),
                'deleteConfirmation' => $role->is_system
                    ? null
                    : route('admin.role.confirmDelete', ['id' => $role->id]),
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
            ->route('admin.role.index')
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
