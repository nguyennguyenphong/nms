<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\User;

use App\Helpers\DateTimeHelper;
use App\Models\Role;
use App\Models\RoleUser;
use App\Models\User;
use App\Modules\Admin\Application\Services\EmailSubscriber\EmailDigestService;
use App\Modules\Admin\Application\Services\User\AdminUserQrCodeService;
use App\Modules\Admin\Application\Services\User\UserService;
use App\Modules\Admin\Application\UseCases\User\CreateUserUseCase;
use App\Modules\Admin\Application\UseCases\User\DeleteUserUseCase;
use App\Modules\Admin\Application\UseCases\User\GetAllUserUseCase;
use App\Modules\Admin\Application\UseCases\User\GetUserDetailUseCase;
use App\Modules\Admin\Application\UseCases\User\UpdateUserUseCase;
use App\Modules\Admin\Domain\Entities\User as UserEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Infrastructure\Mail\UserPasswordResetByAdminMail;
use App\Modules\Admin\Presentation\Http\Requests\User\UserRequest;
use App\Modules\Admin\Presentation\ViewModels\User\UserViewModel;
use App\Modules\Common\Application\Services\Authorization\AdminAuthorizationService;
use App\Modules\Common\Infrastructure\Support\MediaStorage;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    private const SORT_COLUMN_MAP = [
        'username' => 'username',
        'email' => 'email',
        'phone' => 'phone',
        'isActive' => 'is_active',
        'is_active' => 'is_active',
        'twoFactorEnabled' => 'two_factor_enabled',
        'two_factor_enabled' => 'two_factor_enabled',
        'lastLoginAt' => 'last_login_at',
        'last_login_at' => 'last_login_at',
        'lockedUntil' => 'locked_until',
        'locked_until' => 'locked_until',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    public function __construct(
        protected readonly CreateUserUseCase $createUseCase,
        protected readonly GetAllUserUseCase $getAllUseCase,
        protected readonly GetUserDetailUseCase $getDetailUseCase,
        protected readonly UpdateUserUseCase $updateUseCase,
        protected readonly DeleteUserUseCase $deleteUseCase,
        protected readonly UserService $userService,
        protected readonly AdminUserQrCodeService $qrCodeService,
    ) {}

    public function index(Request $request): Response
    {
        $filters = $this->resolveFilters($request);
        $paginator = $this->getAllUseCase->execute($filters);

        $userIds = collect($paginator->items())
            ->map(static fn (UserEntity $entity): int => $entity->getId())
            ->all();

        $rolesByUserId = $userIds !== []
            ? User::query()
                ->with('roles:id,role_name')
                ->whereIn('id', $userIds)
                ->get()
                ->mapWithKeys(static fn (object $user): array => [
                    $user->id => $user->roles
                        ->map(static fn ($role): string => (string) $role->role_name)
                        ->values()
                        ->all(),
                ])
                ->all()
            : [];

        $paginator->through(static function (UserEntity $entity) use ($rolesByUserId): array {
            $viewModel = UserViewModel::fromEntity($entity);
            $viewModel->roles = $rolesByUserId[$entity->getId()] ?? [];

            return $viewModel->toArray();
        });

        $counts = $this->userService->getCounts();

        return Inertia::render('admin/user/index', [
            'users' => $paginator,
            'totalUsers' => $counts['total'],
            'totalActive' => $counts['active'],
            'totalInactive' => $counts['inactive'],
            'totalLocked' => $counts['locked'],
            'totalDeleted' => $counts['deleted'],
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
                'page' => $filters['page'],
            ],
            'urls' => [
                'index' => route('admin.user.index'),
                'create' => route('admin.user.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/user/create', [
            'urls' => [
                'index' => route('admin.user.index'),
                'store' => route('admin.user.store'),
            ],
        ]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            if ($request->hasFile('user_avatar')) {
                $stored = app(\App\Modules\Admin\Application\Services\RichEditor\RichEditorUploadService::class)->store(
                    $request->file('user_avatar'),
                    'image',
                    'user-avatars',
                    \App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor::PRESET_AVATAR,
                );
                $data['user_avatar'] = $stored['path'];
            }

            $created = $this->createUseCase->execute($data);
            \App\Modules\Common\Infrastructure\Jobs\GenerateUserQrCodeJob::dispatch($created->getId(), true)->afterCommit();

            $response = redirect()
                ->route('admin.user.show', ['id' => $created->getId()])
                ->with(['type' => 'success', 'message' => trans('admin.messages.created')]);
        } catch (BusinessException $exception) {
            $response = $this->redirectBackWithError($exception->getMessage());
        } catch (\Throwable $exception) {
            $this->logError('Failed to store user', $exception);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function show(int $id): Response|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);
            $viewModel = UserViewModel::fromEntity($entity);
            $userModel = User::query()
                ->with('roles:id,role_name')
                ->where('id', $id)
                ->first();
            $viewModel->roles = $userModel
                ? $userModel->roles
                    ->map(static fn ($role): string => (string) $role->role_name)
                    ->values()
                    ->all()
                : [];

            $response = Inertia::render('admin/user/show', [
                'item' => $viewModel->toArray(),
                'urls' => [
                    'index' => route('admin.user.index'),
                    'update' => route('admin.user.update', ['id' => $id]),
                    'lock' => route('admin.user.lock', ['id' => $id]),
                    'resetPassword' => route('admin.user.resetPassword', ['id' => $id]),
                    'deleteConfirmation' => route('admin.user.confirmDelete', ['id' => $id]),
                ],
            ]);
        } catch (NotFoundException) {
            $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to load user detail', $exception, ['id' => $id]);
            $response = $this->redirectIndexWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function update(UserRequest $request, int $id): RedirectResponse
    {
        try {
            $existingUser = User::query()->whereKey($id)->first();
            if ($this->cannotManageSuperadminAccount($existingUser)) {
                $response = $this->redirectBackWithError(trans('admin.user.messages.onlySuperadminCanManageSuperadmin'));
            } else {
                $data = $request->validated();
                if ($request->hasFile('user_avatar')) {
                    $stored = app(\App\Modules\Admin\Application\Services\RichEditor\RichEditorUploadService::class)->store(
                        $request->file('user_avatar'),
                        'image',
                        'user-avatars',
                        \App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor::PRESET_AVATAR,
                    );
                    $data['user_avatar'] = $stored['path'];
                }

                $result = $this->updateUseCase->execute($id, $data);
                $dirty = $this->syncUserQrIfNeeded($existingUser, $id, (string) $data['username']) || $result->isDirty;
                $selfLogoutRedirect = $this->resolveSelfLogoutRedirect($request, $id);

                $response = $selfLogoutRedirect ?? redirect()
                    ->route('admin.user.show', ['id' => $id])
                    ->with([
                        'type' => $dirty ? 'success' : 'info',
                        'message' => $dirty ? trans('admin.messages.updated') : trans('admin.messages.noChanges'),
                    ]);
            }
        } catch (NotFoundException) {
            $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (BusinessException $exception) {
            $response = $this->redirectBackWithError($exception->getMessage());
        } catch (\Throwable $exception) {
            $this->logError('Failed to update user', $exception, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        try {
            $targetUser = User::query()->whereKey($id)->first();
            $deleteError = $this->resolveUserDeleteGuardError($targetUser, $id);
            if ($deleteError !== null) {
                $response = $this->redirectIndexWithError($deleteError);
            } else {
                $entity = $this->getDetailUseCase->execute($id);
                $response = Inertia::render('admin/user/delete', [
                    'item' => UserViewModel::fromEntity($entity)->toArray(),
                    'urls' => [
                        'index' => route('admin.user.index'),
                        'detail' => route('admin.user.show', ['id' => $id]),
                        'delete' => route('admin.user.delete', ['id' => $id]),
                    ],
                ]);
            }
        } catch (NotFoundException) {
            $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to load user delete confirmation', $exception, ['id' => $id]);
            $response = $this->redirectIndexWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $targetUser = User::query()->whereKey($id)->first();
            $deleteError = $this->resolveUserDeleteGuardError($targetUser, $id);
            if ($deleteError !== null) {
                $response = $this->redirectBackWithError($deleteError);
            } else {
                $this->deleteUseCase->execute($id);
                app(AdminAuthorizationService::class)->forceRevokeAllUserSessions($id);
                $response = redirect()
                    ->route('admin.user.index')
                    ->with(['type' => 'success', 'message' => trans('admin.messages.deleted')]);
            }
        } catch (NotFoundException) {
            $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (BusinessException $exception) {
            $response = $this->redirectBackWithError($exception->getMessage());
        } catch (\Throwable $exception) {
            $this->logError('Failed to delete user', $exception, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function lockUser(Request $request, int $id): RedirectResponse
    {
        if ((int) Auth::guard('admin')->id() === $id) {
            return $this->redirectBackWithError(trans('admin.user.messages.cannotLockSelf'));
        }

        $request->validate([
            'is_active' => ['required', 'boolean'],
            'locked_until' => ['nullable', 'date', 'after:'.now()->endOfDay()->toDateTimeString()],
        ], [
            'is_active.boolean' => trans('admin.validation.boolean'),
            'locked_until.date' => trans('admin.validation.date'),
            'locked_until.after' => trans('admin.user.validation.lockedUntilAfterToday'),
        ]);

        try {
            $user = User::query()->whereKey($id)->first();
            if ($user === null) {
                $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
            } elseif ($this->cannotManageSuperadminAccount($user)) {
                $response = $this->redirectBackWithError(trans('admin.user.messages.onlySuperadminCanManageSuperadmin'));
            } else {
                $response = $this->applyLockState($request, $user);
            }
        } catch (\Throwable $exception) {
            $this->logError('Failed to update user lock status', $exception, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function resetPassword(Request $request, int $id, EmailDigestService $digestService): RedirectResponse
    {
        if ((int) Auth::guard('admin')->id() === $id) {
            return $this->redirectBackWithError(trans('admin.user.messages.cannotResetOwnPassword'));
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'max:20', 'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/'],
        ], [
            'password.required' => trans('admin.validation.required'),
            'password.string' => trans('admin.validation.string'),
            'password.min' => trans('admin.user.validation.resetPasswordFormat'),
            'password.max' => trans('admin.user.validation.resetPasswordFormat'),
            'password.regex' => trans('admin.user.validation.resetPasswordFormat'),
        ]);

        try {
            $user = User::query()->whereKey($id)->first();
            if ($user === null) {
                $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
            } elseif ($this->cannotManageSuperadminAccount($user)) {
                $response = $this->redirectBackWithError(trans('admin.user.messages.onlySuperadminCanManageSuperadmin'));
            } else {
                $plainPassword = (string) $validated['password'];
                $templeInfo = $digestService->resolveTempleInfo();
                $user->forceFill([
                    'password' => $plainPassword,
                    'remember_token' => null,
                    'login_attempts' => 0,
                    'locked_until' => null,
                    'updated_by' => Auth::guard('admin')->id(),
                ])->save();

                app(AdminAuthorizationService::class)->forceRevokeAllUserSessions($id);

                Mail::to($user->email)->queue(new UserPasswordResetByAdminMail(
                    user: $user,
                    plainPassword: $plainPassword,
                    templeName: $templeInfo['name'],
                    resetAt: DateTimeHelper::formatDateTime(now()),
                ));

                $response = redirect()
                    ->route('admin.user.show', ['id' => $id])
                    ->with(['type' => 'success', 'message' => trans('admin.user.messages.passwordResetSent', ['email' => $user->email])]);
            }
        } catch (\Throwable $exception) {
            $this->logError('Failed to reset user password', $exception, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.user.messages.passwordResetFailed'));
        }

        return $response;
    }

    private function syncUserQrIfNeeded(?User $existingUser, int $id, string $nextUsername): bool
    {
        $usernameChanged = $existingUser !== null && $existingUser->username !== $nextUsername;
        $needsQr = $usernameChanged || empty($existingUser?->image_qr);

        if ($needsQr) {
            \App\Modules\Common\Infrastructure\Jobs\GenerateUserQrCodeJob::dispatch($id, $usernameChanged)->afterCommit();

            return true;
        }

        return false;
    }

    private function resolveSelfLogoutRedirect(Request $request, int $id): ?RedirectResponse
    {
        $currentUser = (int) Auth::guard('admin')->id() === $id
            ? User::query()->whereKey($id)->first()
            : null;

        if ((int) Auth::guard('admin')->id() !== $id) {
            return null;
        }

        $isLockedNow = $currentUser?->locked_until !== null && $currentUser->locked_until->isFuture();
        $shouldLogout = $currentUser === null || ! $currentUser->is_active || $isLockedNow;
        $redirect = null;

        if ($shouldLogout) {
            $message = $isLockedNow
                ? __('admin.validation.accountLocked', [
                    'minutes' => max(1, (int) ceil(now()->diffInMinutes($currentUser->locked_until, false))),
                ])
                : __('admin.validation.accountInactive');

            Auth::guard('admin')->logout();
            $locale = app()->getLocale();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $request->session()->put('locale', $locale);
            $redirect = redirect()->route('admin.auth.login')->with(['type' => 'error', 'message' => $message]);
        }

        return $redirect;
    }

    private function applyLockState(Request $request, User $user): RedirectResponse
    {
        $lockedUntil = $request->input('locked_until');
        $parsedLockedUntil = ! empty($lockedUntil) ? Carbon::parse((string) $lockedUntil) : null;
        $isActive = $request->boolean('is_active');
        $shouldRevoke = ! $isActive || ($parsedLockedUntil !== null && $parsedLockedUntil->isFuture());

        $updateData = [
            'is_active' => $isActive,
            'locked_until' => $parsedLockedUntil,
            'updated_by' => Auth::guard('admin')->id(),
        ];

        if (! $shouldRevoke) {
            $updateData['login_attempts'] = 0;
        } else {
            $updateData['remember_token'] = null;
        }

        $user->forceFill($updateData)->save();
        if ($shouldRevoke) {
            app(AdminAuthorizationService::class)->forceRevokeAllUserSessions((int) $user->id);
        }

        return redirect()
            ->back()
            ->with(['type' => 'success', 'message' => trans('admin.user.messages.lockUpdated')]);
    }

    private function cannotManageSuperadminAccount(?User $targetUser): bool
    {
        if ($targetUser === null) {
            return false;
        }

        $actor = Auth::guard('admin')->user();
        $isActorSuperadmin = $actor instanceof User && $actor->hasRole('superadmin');

        return ! $isActorSuperadmin && RoleUser::query()
            ->where('user_id', $targetUser->id)
            ->where('is_active', true)
            ->whereNull('revoked_at')
            ->whereHas('role', static fn ($q) => $q->where('role_name', 'superadmin'))
            ->exists();
    }

    private function resolveUserDeleteGuardError(?User $targetUser, int $id): ?string
    {
        $error = null;
        if ((int) Auth::guard('admin')->id() === $id) {
            $error = trans('admin.user.messages.cannotDeleteSelf');
        } elseif ($this->cannotManageSuperadminAccount($targetUser)) {
            $error = trans('admin.user.messages.onlySuperadminCanManageSuperadmin');
        } else {
            $superadminRole = $targetUser !== null ? Role::query()->where('role_name', 'superadmin')->first() : null;
            $isTargetSuperadmin = $superadminRole !== null && RoleUser::query()
                ->where('user_id', $id)
                ->where('role_id', $superadminRole->id)
                ->where('is_active', true)
                ->whereNull('revoked_at')
                ->exists();

            if ($isTargetSuperadmin && ! RoleUser::query()
                ->where('role_id', $superadminRole->id)
                ->where('user_id', '!=', $id)
                ->where('is_active', true)
                ->whereNull('revoked_at')
                ->whereHas('user', static fn ($q) => $q->where('is_active', true))
                ->exists()
            ) {
                $error = trans('admin.user.messages.cannotDeleteLastSuperadmin');
            }
        }

        return $error;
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

        $page = max(1, (int) $request->query('page', 1));

        return [
            'search' => $search,
            'sortBy' => $sortByKey,
            'sortDir' => $sortDir,
            'perPage' => $perPage,
            'sort_by' => $sortColumn,
            'sort_dir' => $sortDir,
            'per_page' => $perPage,
            'page' => $page,
        ];
    }

    private function redirectIndexWithError(string $message): RedirectResponse
    {
        return redirect()
            ->route('admin.user.index')
            ->with([
                'type' => 'error',
                'message' => $message,
            ]);
    }

    private function redirectBackWithError(string $message): RedirectResponse
    {
        return redirect()
            ->back()
            ->withInput()
            ->with([
                'type' => 'error',
                'message' => $message,
            ]);
    }

    /**
     * @param  array<string, mixed>  $context
     */
    private function logError(string $message, \Throwable $exception, array $context = []): void
    {
        Log::error($message, [
            ...$context,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);
    }
}
