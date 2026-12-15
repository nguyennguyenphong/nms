<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Monastic;

use App\Models\Monastic as MonasticModel;
use App\Models\User;
use App\Modules\Admin\Application\Services\Monastic\MonasticDataTableService;
use App\Modules\Admin\Application\Services\Monastic\MonasticMediaHelper;
use App\Modules\Admin\Application\Services\Monastic\MonasticService;
use App\Modules\Admin\Application\UseCases\Monastic\CreateMonasticUseCase;
use App\Modules\Admin\Application\UseCases\Monastic\DeleteMonasticUseCase;
use App\Modules\Admin\Application\UseCases\Monastic\GetAllMonasticUseCase;
use App\Modules\Admin\Application\UseCases\Monastic\GetMonasticDetailUseCase;
use App\Modules\Admin\Application\UseCases\Monastic\UpdateMonasticUseCase;
use App\Modules\Admin\Domain\Entities\Monastic as MonasticEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\Monastic\MonasticRequest;
use App\Modules\Admin\Presentation\ViewModels\Monastic\MonasticViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class MonasticController extends Controller
{
    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    private const USER_SEARCH_LIMIT = 20;

    private const SORT_COLUMN_MAP = [
        'dharmaName' => 'dharma_name',
        'dharma_name' => 'dharma_name',
        'fullName' => 'full_name',
        'full_name' => 'full_name',
        'gender' => 'gender',
        'rankTitle' => 'rank_title',
        'rank_title' => 'rank_title',
        'roleAtTemple' => 'role_at_temple',
        'role_at_temple' => 'role_at_temple',
        'displayOrder' => 'display_order',
        'display_order' => 'display_order',
        'isCurrent' => 'is_current',
        'is_current' => 'is_current',
        'isPublished' => 'is_published',
        'is_published' => 'is_published',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    public function __construct(
        private readonly CreateMonasticUseCase $createMonasticUseCase,
        private readonly GetAllMonasticUseCase $getAllMonasticUseCase,
        private readonly GetMonasticDetailUseCase $getMonasticDetailUseCase,
        private readonly UpdateMonasticUseCase $updateMonasticUseCase,
        private readonly DeleteMonasticUseCase $deleteMonasticUseCase,
        private readonly MonasticService $service,
        private readonly MonasticDataTableService $dataTableService,
        private readonly MonasticMediaHelper $mediaHelper,
    ) {}

    public function index(Request $request): Response|JsonResponse
    {
        $isInertiaRequest = $request->header('X-Inertia') === 'true';

        if (! $isInertiaRequest && ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json')) {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = $this->resolveFilters($request);
        $paginator = $this->getAllMonasticUseCase->execute($filters);

        $paginator->through(
            fn (MonasticEntity $entity): array => MonasticViewModel::fromEntity($entity)->toArray()
        );

        $stats = $this->service->getStats();

        return Inertia::render('admin/monastic/index', [
            'monastics' => $paginator,
            'totalRecords' => $stats['total'],
            'totalCurrent' => $stats['current'],
            'totalHidden' => $stats['hidden'],
            'totalDeletedData' => $stats['deleted'],
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
                'page' => $filters['page'],
            ],
            'urls' => [
                'index' => route('admin.monastic.index'),
                'create' => route('admin.monastic.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/monastic/create', [
            'users' => $this->queryUserOptions(),
            'genders' => $this->getGenderOptions(),
            'urls' => [
                'index' => route('admin.monastic.index'),
                'store' => route('admin.monastic.store'),
                'searchUsers' => route('admin.monastic.users.search'),
            ],
        ]);
    }

    public function searchUsers(Request $request): JsonResponse
    {
        $rawSearch = $request->query('search', '');
        $search = is_string($rawSearch) ? mb_substr(trim($rawSearch), 0, 100) : '';
        $excludeMonasticId = $request->query('excludeMonasticId');
        $excludeId = is_numeric($excludeMonasticId) ? (int) $excludeMonasticId : null;

        return response()->json([
            'data' => $this->queryUserOptions(
                search: $search !== '' ? $search : null,
                excludeMonasticId: $excludeId,
            ),
        ]);
    }

    public function store(MonasticRequest $request): RedirectResponse
    {
        $data = $this->mediaHelper->prepareStorePayload($request);

        try {
            $entity = $this->createMonasticUseCase->execute($data);

            return redirect()
                ->route('admin.monastic.detail', $entity->getId())
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException $exception) {
            return $this->redirectBackWithError($exception->getMessage());
        } catch (\Throwable $exception) {
            $this->logError('Failed to store monastic', $exception);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function edit(int $id): Response|RedirectResponse
    {
        try {
            $entity = $this->getMonasticDetailUseCase->execute($id);

            return Inertia::render('admin/monastic/show', [
                'item' => MonasticViewModel::fromEntity($entity)->toArray(),
                'users' => $this->queryUserOptions(
                    selectedUserId: $entity->getUserId(),
                    excludeMonasticId: $entity->getId(),
                ),
                'genders' => $this->getGenderOptions(),
                'urls' => [
                    'index' => route('admin.monastic.index'),
                    'update' => route('admin.monastic.update', $id),
                    'deleteConfirmation' => route('admin.monastic.confirmDelete', $id),
                    'searchUsers' => route('admin.monastic.users.search'),
                ],
            ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to load monastic detail', $exception, ['id' => $id]);

            return $this->redirectIndexWithError(trans('admin.messages.error'));
        }
    }

    public function update(MonasticRequest $request, int $id): RedirectResponse
    {
        try {
            $existing = $this->getMonasticDetailUseCase->execute($id);
            $data = $this->mediaHelper->prepareUpdateAvatarPayload($request, $existing->getAvatar());
            $result = $this->updateMonasticUseCase->execute($id, $data);

            return $result->isDirty
                ? redirect()
                    ->route('admin.monastic.detail', $id)
                    ->with([
                        'type' => 'success',
                        'message' => trans('admin.messages.updated'),
                    ])
                : redirect()
                    ->route('admin.monastic.detail', $id)
                    ->with([
                        'type' => 'info',
                        'message' => trans('admin.messages.noChanges'),
                    ]);
        } catch (ConcurrencyException) {
            return $this->redirectBackWithError(trans('admin.messages.concurrency'));
        } catch (BusinessException $exception) {
            return $this->redirectBackWithError($exception->getMessage());
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to update monastic', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        try {
            $entity = $this->getMonasticDetailUseCase->execute($id);

            return Inertia::render('admin/monastic/delete', [
                'item' => MonasticViewModel::fromEntity($entity)->toArray(),
                'urls' => [
                    'index' => route('admin.monastic.index'),
                    'delete' => route('admin.monastic.delete', $id),
                ],
            ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to load delete confirmation for monastic', $exception, ['id' => $id]);

            return $this->redirectIndexWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteMonasticUseCase->execute($id);

            return redirect()
                ->route('admin.monastic.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (ConcurrencyException) {
            return $this->redirectBackWithError(trans('admin.messages.concurrency'));
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to delete monastic', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * Query a bounded page of user options for the linked-account combobox so large user tables stay fast.
     *
     * @return list<array{value: string, label: string, disabled?: bool}>
     */
    private function queryUserOptions(
        ?string $search = null,
        ?int $selectedUserId = null,
        ?int $excludeMonasticId = null,
    ): array {
        $query = User::query()
            ->select(['id', 'username', 'email'])
            ->orderBy('username');

        if ($search !== null && $search !== '') {
            $escaped = str_replace(['\\', '%'], ['\\\\', '\\%'], $search);
            $pattern = '%'.mb_strtolower($escaped).'%';

            $query->where(function ($subQuery) use ($pattern): void {
                $subQuery->whereRaw('LOWER(username) like ?', [$pattern])
                    ->orWhereRaw('LOWER(email) like ?', [$pattern]);
            });
        }

        $users = $query->limit(self::USER_SEARCH_LIMIT)->get();

        if ($selectedUserId !== null && ! $users->contains('id', $selectedUserId)) {
            $selectedUser = User::query()
                ->select(['id', 'username', 'email'])
                ->where('id', $selectedUserId)
                ->first();

            if ($selectedUser !== null) {
                $users->prepend($selectedUser);
            }
        }

        $userIds = $users->pluck('id')->all();
        $linkedUserIds = $userIds === []
            ? []
            : MonasticModel::withTrashed()
                ->whereIn('user_id', $userIds)
                ->when(
                    $excludeMonasticId !== null,
                    static fn ($q) => $q->where('id', '!=', $excludeMonasticId),
                )
                ->pluck('user_id')
                ->all();

        $linkedLookup = array_flip(array_map('intval', $linkedUserIds));

        return $users
            ->map(static function (User $user) use ($linkedLookup): array {
                $id = (int) $user->id;
                $option = [
                    'value' => (string) $id,
                    'label' => trim(($user->username ?? '').($user->email ? ' ('.$user->email.')' : '')),
                ];

                if (isset($linkedLookup[$id])) {
                    $option['disabled'] = true;
                }

                return $option;
            })
            ->values()
            ->all();
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private function getGenderOptions(): array
    {
        return [
            ['value' => 'male', 'label' => trans('admin.monastic.genders.male')],
            ['value' => 'female', 'label' => trans('admin.monastic.genders.female')],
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
        $requestedSortDirection = $request->query('sortDir', $request->query('sort_dir', 'desc'));
        $requestedPerPage = $request->query('perPage', $request->query('per_page', '10'));
        $requestedPage = $request->query('page', '1');

        $hasValidSort = is_string($requestedSortBy) && isset(self::SORT_COLUMN_MAP[$requestedSortBy]);
        $dbSortColumn = $hasValidSort ? self::SORT_COLUMN_MAP[$requestedSortBy] : 'updated_at';
        $camelSortKey = $hasValidSort ? $requestedSortBy : 'updatedAt';

        $sortDir = $requestedSortDirection === 'asc' ? 'asc' : 'desc';

        $perPage = is_numeric($requestedPerPage) && in_array((int) $requestedPerPage, self::PER_PAGE_OPTIONS, true)
            ? (int) $requestedPerPage
            : 10;

        $page = is_numeric($requestedPage) ? max(1, (int) $requestedPage) : 1;

        return [
            'search' => $search,
            'sortBy' => $camelSortKey,
            'sortDir' => $sortDir,
            'perPage' => $perPage,
            'sort_by' => $dbSortColumn,
            'sort_dir' => $sortDir,
            'per_page' => $perPage,
            'page' => $page,
        ];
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

    private function redirectIndexWithError(string $message): RedirectResponse
    {
        return redirect()
            ->route('admin.monastic.index')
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
