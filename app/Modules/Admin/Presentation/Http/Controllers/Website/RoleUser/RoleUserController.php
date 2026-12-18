<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\RoleUser;

use App\Helpers\DateTimeHelper;
use App\Models\Role;
use App\Models\RoleUser;
use App\Models\User;
use App\Modules\Admin\Presentation\Http\Requests\RoleUser\RoleUserRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class RoleUserController extends Controller
{
    private const PER_PAGE_OPTIONS = [10, 15, 25, 50];

    private const USER_SEARCH_LIMIT = 20;

    private const SORT_COLUMN_MAP = [
        'userName' => 'user_name',
        'user_name' => 'user_name',
        'roleName' => 'role_name',
        'role_name' => 'role_name',
        'assignedAt' => 'assigned_at',
        'assigned_at' => 'assigned_at',
        'revokedAt' => 'revoked_at',
        'revoked_at' => 'revoked_at',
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

        $query = RoleUser::query()
            ->with([
                'user:id,username,email',
                'role:id,role_name,is_active',
                'assigner:id,username',
                'revoker:id,username',
                'creator:id,username',
                'updater:id,username',
            ]);

        if ($filters['search'] !== null) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $filters['search']);
            $likePattern = '%'.mb_strtolower($escaped).'%';
            $query->where(function ($subQuery) use ($likePattern): void {
                $subQuery->whereHas('user', function ($userQuery) use ($likePattern): void {
                    $userQuery->whereRaw('LOWER(username) like ?', [$likePattern])
                        ->orWhereRaw('LOWER(email) like ?', [$likePattern]);
                })->orWhereHas('role', function ($roleQuery) use ($likePattern): void {
                    $roleQuery->whereRaw('LOWER(role_name) like ?', [$likePattern]);
                });
            });
        }

        if ($filters['sort_by'] === 'user_name') {
            $query->orderBy(
                User::query()->select('username')->whereColumn('users.id', 'role_user.user_id')->limit(1),
                $filters['sort_dir'],
            );
        } elseif ($filters['sort_by'] === 'role_name') {
            $query->orderBy(
                Role::query()->select('role_name')->whereColumn('role.id', 'role_user.role_id')->limit(1),
                $filters['sort_dir'],
            );
        } else {
            $query->orderBy($filters['sort_by'], $filters['sort_dir']);
        }

        $roleUsers = $query->paginate($filters['per_page'])
            ->through(fn (RoleUser $roleUser): array => $this->formatRoleUser($roleUser));

        $counts = RoleUser::query()
            ->selectRaw(
                'COUNT(*) as total, '
                .'SUM(CASE WHEN is_active = true THEN 1 ELSE 0 END) as active, '
                .'SUM(CASE WHEN is_active = false THEN 1 ELSE 0 END) as revoked'
            )
            ->first();

        return Inertia::render('admin/role-user/index', [
            'roleUsers' => $roleUsers,
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'totalAssignments' => (int) ($counts?->total ?? 0),
            'activeAssignments' => (int) ($counts?->active ?? 0),
            'revokedAssignments' => (int) ($counts?->revoked ?? 0),
            'perPageOptions' => self::PER_PAGE_OPTIONS,
            'urls' => [
                'list' => route('admin.role-user.index'),
                'create' => route('admin.role-user.create'),
            ],
        ]);
    }

    public function searchUsers(Request $request): JsonResponse
    {
        $rawSearch = $request->query('search');
        $search = is_string($rawSearch) ? trim($rawSearch) : '';

        $rawSelected = $request->query('selectedUserId');
        $selectedUserId = is_numeric($rawSelected) ? (int) $rawSelected : null;

        return response()->json([
            'data' => $this->queryUserOptions(
                search: $search !== '' ? $search : null,
                selectedUserId: $selectedUserId,
            ),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/role-user/create', [
            'users' => $this->queryUserOptions(),
            'roles' => $this->getRoleOptions(),
            'urls' => [
                'list' => route('admin.role-user.index'),
                'store' => route('admin.role-user.store'),
                'searchUsers' => route('admin.role-user.users.search'),
            ],
        ]);
    }

    public function store(RoleUserRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $userId = (int) $data['user_id'];
            $roleId = (int) $data['role_id'];
            $isActive = (bool) $data['is_active'];

            if (! $this->canManageRoleAssignment($roleId)) {
                return $this->redirectBackWithError(trans('admin.roleUser.messages.onlySuperadminCanManageSuperadmin'));
            }

            $adminId = Auth::guard('admin')->id();

            $roleUser = DB::transaction(function () use ($userId, $roleId, $isActive, $adminId): RoleUser {
                $trashed = RoleUser::withTrashed()
                    ->where('user_id', $userId)
                    ->where('role_id', $roleId)
                    ->whereNotNull('deleted_at')
                    ->first();

                if ($trashed !== null) {
                    $trashed->restore();
                    $trashed->forceFill([
                        'is_active' => $isActive,
                        'assigned_at' => now(),
                        'assigned_by' => $adminId,
                        'revoked_at' => $isActive ? null : now(),
                        'revoked_by' => $isActive ? null : $adminId,
                        'updated_by' => $adminId,
                    ])->save();

                    return $trashed;
                }

                return RoleUser::query()->create([
                    'user_id' => $userId,
                    'role_id' => $roleId,
                    'is_active' => $isActive,
                    'assigned_at' => now(),
                    'assigned_by' => $adminId,
                    'revoked_at' => $isActive ? null : now(),
                    'revoked_by' => $isActive ? null : $adminId,
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                ]);
            });

            return redirect()
                ->route('admin.role-user.show', ['id' => $roleUser->id])
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (\Throwable $exception) {
            Log::error('Failed to create role user assignment', ['exception' => $exception]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $roleUser = RoleUser::query()
            ->with([
                'user:id,username,email',
                'role:id,role_name,is_active',
                'assigner:id,username',
                'revoker:id,username',
                'creator:id,username',
                'updater:id,username',
            ])
            ->whereKey($id)
            ->first();

        if ($roleUser === null) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        }

        if ($this->isLastActiveSuperadminAssignment($roleUser)) {
            return $this->redirectBackWithError(trans('admin.roleUser.messages.cannotRevokeLastSuperadmin'));
        }

        return Inertia::render('admin/role-user/show', [
            'item' => $this->formatRoleUser($roleUser),
            'users' => $this->queryUserOptions(selectedUserId: $roleUser->user_id),
            'roles' => $this->getRoleOptions($roleUser->role_id),
            'urls' => [
                'list' => route('admin.role-user.index'),
                'update' => route('admin.role-user.update', ['id' => $id]),
                'deleteConfirmation' => route('admin.role-user.confirmDelete', ['id' => $id]),
                'searchUsers' => route('admin.role-user.users.search'),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $roleUser = RoleUser::query()
            ->with([
                'user:id,username,email',
                'role:id,role_name,is_active',
                'assigner:id,username',
                'revoker:id,username',
                'creator:id,username',
                'updater:id,username',
            ])
            ->whereKey($id)
            ->first();

        if ($roleUser === null) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        }

        if ($this->isLastActiveSuperadminAssignment($roleUser)) {
            return $this->redirectBackWithError(trans('admin.roleUser.messages.cannotRevokeLastSuperadmin'));
        }

        if (! $this->canManageRoleAssignment((int) $roleUser->role_id)) {
            return $this->redirectBackWithError(trans('admin.roleUser.messages.onlySuperadminCanManageSuperadmin'));
        }

        return Inertia::render('admin/role-user/delete', [
            'item' => $this->formatRoleUser($roleUser),
            'urls' => [
                'list' => route('admin.role-user.index'),
                'show' => route('admin.role-user.show', ['id' => $id]),
                'delete' => route('admin.role-user.delete', ['id' => $id]),
            ],
        ]);
    }

    public function update(RoleUserRequest $request, int $id): RedirectResponse
    {
        try {
            $roleUser = RoleUser::query()->whereKey($id)->first();
            if ($roleUser === null) {
                return $this->redirectIndexWithError(trans('admin.messages.notFound'));
            }

            if ($this->isLastActiveSuperadminAssignment($roleUser)) {
                return $this->redirectBackWithError(trans('admin.roleUser.messages.cannotRevokeLastSuperadmin'));
            }

            $data = $request->validated();
            $nextUserId = (int) $data['user_id'];
            $nextRoleId = (int) $data['role_id'];
            $nextActive = (bool) $data['is_active'];
            $wasActive = (bool) $roleUser->is_active;

            if (! $this->canManageRoleAssignment((int) $roleUser->role_id, $nextRoleId)) {
                return $this->redirectBackWithError(trans('admin.roleUser.messages.onlySuperadminCanManageSuperadmin'));
            }

            if (
                $this->isLastActiveSuperadminAssignment($roleUser)
                && ($nextUserId !== (int) $roleUser->user_id
                    || $nextRoleId !== (int) $roleUser->role_id
                    || ! $nextActive)
            ) {
                return $this->redirectBackWithError(trans('admin.roleUser.messages.cannotRevokeLastSuperadmin'));
            }

            $roleUser->fill([
                'user_id' => $nextUserId,
                'role_id' => $nextRoleId,
                'is_active' => $nextActive,
            ]);

            if (! $roleUser->isDirty()) {
                return redirect()
                    ->route('admin.role-user.show', ['id' => $id])
                    ->with([
                        'type' => 'info',
                        'message' => trans('admin.messages.noChanges'),
                    ]);
            }

            DB::transaction(function () use ($roleUser, $wasActive, $nextActive): void {
                $adminId = Auth::guard('admin')->id();
                if ($wasActive && ! $nextActive) {
                    $roleUser->revoked_at = now();
                    $roleUser->revoked_by = $adminId;
                } elseif (! $wasActive && $nextActive) {
                    $roleUser->revoked_at = null;
                    $roleUser->revoked_by = null;
                    $roleUser->assigned_at = now();
                    $roleUser->assigned_by = $adminId;
                }

                $roleUser->updated_by = $adminId;
                $roleUser->save();
            });

            return redirect()
                ->route('admin.role-user.show', ['id' => $id])
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.updated'),
                ]);
        } catch (\Throwable $exception) {
            Log::error('Failed to update role user assignment', ['id' => $id, 'exception' => $exception]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $roleUser = RoleUser::query()->whereKey($id)->first();
            if ($roleUser === null) {
                return $this->redirectIndexWithError(trans('admin.messages.notFound'));
            }

            if (! $this->canManageRoleAssignment((int) $roleUser->role_id)) {
                return $this->redirectBackWithError(trans('admin.roleUser.messages.onlySuperadminCanManageSuperadmin'));
            }

            if ($this->isLastActiveSuperadminAssignment($roleUser)) {
                return $this->redirectBackWithError(trans('admin.roleUser.messages.cannotRevokeLastSuperadmin'));
            }

            DB::transaction(function () use ($roleUser): void {
                $adminId = Auth::guard('admin')->id();
                $roleUser->forceFill([
                    'is_active' => false,
                    'revoked_at' => $roleUser->revoked_at ?? now(),
                    'revoked_by' => $roleUser->revoked_by ?? $adminId,
                    'updated_by' => $adminId,
                ])->save();
                $roleUser->delete();
            });

            return redirect()
                ->route('admin.role-user.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (\Throwable $exception) {
            Log::error('Failed to delete role user assignment', ['id' => $id, 'exception' => $exception]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @return array<int, array{value: string, label: string, disabled: bool}>
     */
    private function queryUserOptions(?string $search = null, ?int $selectedUserId = null): array
    {
        $query = User::query()
            ->select(['id', 'username', 'email', 'is_active'])
            ->where(function ($subQuery) use ($selectedUserId): void {
                $subQuery->where('is_active', true);
                if ($selectedUserId !== null) {
                    $subQuery->orWhereKey($selectedUserId);
                }
            })
            ->orderBy('username');

        if ($search !== null && $search !== '') {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $pattern = '%'.mb_strtolower($escaped).'%';

            $query->where(function ($subQuery) use ($pattern): void {
                $subQuery->whereRaw('LOWER(username) like ?', [$pattern])
                    ->orWhereRaw('LOWER(email) like ?', [$pattern]);
            });
        }

        $users = $query->limit(self::USER_SEARCH_LIMIT)->get();

        if ($selectedUserId !== null && ! $users->contains('id', $selectedUserId)) {
            $selectedUser = User::query()
                ->select(['id', 'username', 'email', 'is_active'])
                ->whereKey($selectedUserId)
                ->first();

            if ($selectedUser !== null) {
                $users->prepend($selectedUser);
            }
        }

        return $users
            ->map(static fn (User $user): array => [
                'value' => (string) $user->id,
                'label' => $user->email ? "{$user->username} ({$user->email})" : $user->username,
                'disabled' => ! $user->is_active,
            ])
            ->values()
            ->all();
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

    private function canManageRoleAssignment(int ...$roleIds): bool
    {
        $actor = Auth::guard('admin')->user();
        if ($actor instanceof User && $actor->hasRole('superadmin')) {
            return true;
        }

        $superadminRoleId = Role::query()->where('role_name', 'superadmin')->value('id');
        if ($superadminRoleId === null) {
            return true;
        }

        return ! in_array((int) $superadminRoleId, $roleIds, true);
    }

    /**
     * @return array<string, mixed>
     */
    private function formatRoleUser(RoleUser $roleUser): array
    {
        return [
            'id' => $roleUser->id,
            'user_id' => $roleUser->user_id,
            'role_id' => $roleUser->role_id,
            'user_name' => $roleUser->user?->username,
            'user_email' => $roleUser->user?->email,
            'user_show_url' => $roleUser->user_id
                ? route('admin.user.show', ['id' => $roleUser->user_id])
                : null,
            'role_name' => $roleUser->role?->role_name,
            'role_show_url' => $roleUser->role_id
                ? route('admin.role.show', ['id' => $roleUser->role_id])
                : null,
            'is_active' => (bool) $roleUser->is_active,
            'assigned_at' => DateTimeHelper::formatNullableDateTime($roleUser->assigned_at),
            'assigned_by_name' => $roleUser->assigner?->username,
            'revoked_at' => DateTimeHelper::formatNullableDateTime($roleUser->revoked_at),
            'revoked_by_name' => $roleUser->revoker?->username,
            'created_at' => DateTimeHelper::formatNullableDateTime($roleUser->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($roleUser->updated_at),
            'created_by_name' => $roleUser->creator?->username,
            'updated_by_name' => $roleUser->updater?->username,
            'urls' => [
                'show' => route('admin.role-user.show', ['id' => $roleUser->id]),
                'deleteConfirmation' => route('admin.role-user.confirmDelete', ['id' => $roleUser->id]),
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

    private function isLastActiveSuperadminAssignment(RoleUser $roleUser): bool
    {
        if (! $roleUser->is_active) {
            return false;
        }

        $superadminRole = Role::query()->where('role_name', 'superadmin')->first();
        if ($superadminRole === null || (int) $roleUser->role_id !== (int) $superadminRole->id) {
            return false;
        }

        return ! RoleUser::query()
            ->where('role_id', $superadminRole->id)
            ->where('is_active', true)
            ->where('id', '!=', $roleUser->id)
            ->whereHas('user', static fn ($query) => $query->where('is_active', true))
            ->exists();
    }

    private function redirectIndexWithError(string $message): RedirectResponse
    {
        return redirect()
            ->route('admin.role-user.index')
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
