<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Monastic;

use App\Modules\Admin\Application\Services\Monastic\MonasticDataTableService;
use App\Modules\Admin\Application\Services\Monastic\MonasticMediaHelper;
use App\Modules\Admin\Application\Services\Monastic\MonasticService;
use App\Modules\Admin\Application\Services\User\UserService;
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
        private readonly UserService $userService,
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
            'users' => $this->getUserOptions(),
            'genders' => $this->getGenderOptions(),
            'urls' => [
                'index' => route('admin.monastic.index'),
                'store' => route('admin.monastic.store'),
            ],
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
                'users' => $this->getUserOptions(),
                'genders' => $this->getGenderOptions(),
                'urls' => [
                    'index' => route('admin.monastic.index'),
                    'update' => route('admin.monastic.update', $id),
                    'deleteConfirmation' => route('admin.monastic.confirmDelete', $id),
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
     * @return list<array{value: string, label: string}>
     */
    private function getUserOptions(): array
    {
        return array_values(array_map(
            static fn ($user): array => [
                'value' => (string) $user->getId(),
                'label' => trim(($user->getUsername() ?? '').($user->getEmail() ? ' ('.$user->getEmail().')' : '')),
            ],
            $this->userService->getAll()
        ));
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
