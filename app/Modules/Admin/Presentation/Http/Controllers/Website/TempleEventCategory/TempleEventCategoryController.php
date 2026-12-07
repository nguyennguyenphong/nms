<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleEventCategory;

use App\Http\Controllers\Controller;
use App\Models\TempleEvent;
use App\Models\User;
use App\Modules\Admin\Application\Services\TempleEventCategory\TempleEventCategoryDataTableService;
use App\Modules\Admin\Application\Services\TempleEventCategory\TempleEventCategoryService;
use App\Modules\Admin\Application\UseCases\TempleEventCategory\CreateTempleEventCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleEventCategory\DeleteTempleEventCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleEventCategory\GetAllTempleEventCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleEventCategory\GetTempleEventCategoryDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleEventCategory\UpdateTempleEventCategoryUseCase;
use App\Modules\Admin\Domain\Entities\TempleEventCategory as TempleEventCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleEventCategory\TempleEventCategoryRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleEventCategory\TempleEventCategoryViewModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Controller handling administration actions for Temple Event Categories.
 */
class TempleEventCategoryController extends Controller
{
    private const SORT_COLUMN_MAP = [
        'eventCategoryName' => 'event_category_name',
        'event_category_name' => 'event_category_name',
        'slug' => 'slug',
        'displayOrder' => 'display_order',
        'display_order' => 'display_order',
        'isActive' => 'is_active',
        'is_active' => 'is_active',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    public function __construct(
        private readonly CreateTempleEventCategoryUseCase $createTempleEventCategoryUseCase,
        private readonly GetAllTempleEventCategoryUseCase $getAllTempleEventCategoryUseCase,
        private readonly GetTempleEventCategoryDetailUseCase $getTempleEventCategoryDetailUseCase,
        private readonly UpdateTempleEventCategoryUseCase $updateTempleEventCategoryUseCase,
        private readonly DeleteTempleEventCategoryUseCase $deleteTempleEventCategoryUseCase,
        private readonly TempleEventCategoryService $service,
        private readonly TempleEventCategoryDataTableService $dataTableService,
    ) {}

    public function index(Request $request): Response|JsonResponse
    {
        $isInertiaRequest = $request->header('X-Inertia') === 'true';

        if (! $isInertiaRequest && ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json')) {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = $this->resolveFilters($request);
        $paginator = $this->getAllTempleEventCategoryUseCase->execute($filters);
        $userNames = $this->resolveUserNames($paginator->items());

        $paginator->through(
            fn (TempleEventCategoryEntity $entity): TempleEventCategoryViewModel => $this->mapEntityToViewModel($entity, $userNames)
        );

        dd($paginator);

        $stats = $this->service->getStats();

        return Inertia::render('admin/temple-event-category/index', [
            'categories' => $paginator,
            'totalCategories' => $stats['total'],
            'totalActive' => $stats['active'],
            'totalDeletedData' => $stats['deleted'],
            'totalHidden' => $stats['hidden'],
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
                'page' => $filters['page'],
            ],
            'urls' => [
                'index' => route('admin.temple-event-category.index'),
                'create' => route('admin.temple-event-category.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/temple-event-category/create', [
            'urls' => [
                'index' => route('admin.temple-event-category.index'),
                'store' => route('admin.temple-event-category.store'),
            ],
        ]);
    }

    public function store(TempleEventCategoryRequest $request): RedirectResponse
    {
        try {
            $entity = $this->createTempleEventCategoryUseCase->execute($request->validated());

            $response = redirect()
                ->route('admin.temple-event-category.detail', $entity->getId())
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException $e) {
            $response = $this->redirectBackWithError($e->getMessage());
        } catch (\Throwable $e) {
            $this->logError('Failed to store temple event category', $e);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function detail(int $id): Response|RedirectResponse
    {
        return $this->withLoadedCategory($id, function (TempleEventCategoryEntity $entity) use ($id): Response {
            $userNames = $this->resolveUserNames([$entity]);

            return Inertia::render('admin/temple-event-category/show', [
                'item' => $this->mapEntityToViewModel($entity, $userNames),
                'urls' => [
                    'index' => route('admin.temple-event-category.index'),
                    'update' => route('admin.temple-event-category.update', $id),
                    'deleteConfirmation' => route('admin.temple-event-category.confirmDelete', $id),
                ],
            ]);
        }, 'Failed to load temple event category detail');
    }

    public function update(TempleEventCategoryRequest $request, int $id): RedirectResponse
    {
        try {
            $result = $this->updateTempleEventCategoryUseCase->execute($id, $request->validated());

            $response = $result->isDirty
                ? redirect()
                    ->route('admin.temple-event-category.detail', $id)
                    ->with([
                        'type' => 'success',
                        'message' => trans('admin.messages.updated'),
                    ])
                : redirect()
                    ->route('admin.temple-event-category.detail', $id)
                    ->with([
                        'type' => 'info',
                        'message' => trans('admin.messages.noChanges'),
                    ]);
        } catch (ConcurrencyException) {
            $response = $this->redirectBackWithError(trans('admin.messages.concurrency'));
        } catch (BusinessException $e) {
            $response = $this->redirectBackWithError($e->getMessage());
        } catch (NotFoundException) {
            $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $e) {
            $this->logError('Failed to update temple event category', $e, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        return $this->withLoadedCategory($id, function (TempleEventCategoryEntity $entity) use ($id): Response {
            $userNames = $this->resolveUserNames([$entity]);

            $events = TempleEvent::query()
                ->where('event_category_id', $entity->getId())
                ->orderBy('title')
                ->get(['id', 'title'])
                ->map(fn (TempleEvent $event): array => [
                    'id' => $event->id,
                    'title' => $event->title,
                ])
                ->values();

            return Inertia::render('admin/temple-event-category/delete', [
                'item' => $this->mapEntityToViewModel($entity, $userNames),
                'events' => $events,
                'urls' => [
                    'index' => route('admin.temple-event-category.index'),
                    'delete' => route('admin.temple-event-category.delete', $id),
                ],
            ]);
        }, 'Failed to load delete confirmation for temple event category');
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteTempleEventCategoryUseCase->execute($id);

            $response = redirect()
                ->route('admin.temple-event-category.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (NotFoundException) {
            $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $e) {
            $this->logError('Failed to delete temple event category', $e, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    /**
     * @param  callable(TempleEventCategoryEntity): Response  $onLoaded
     */
    private function withLoadedCategory(int $id, callable $onLoaded, string $errorLogMessage): Response|RedirectResponse
    {
        try {
            $entity = $this->getTempleEventCategoryDetailUseCase->execute($id);
            $result = $onLoaded($entity);
        } catch (NotFoundException) {
            $result = $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $e) {
            $this->logError($errorLogMessage, $e, ['id' => $id]);
            $result = $this->redirectIndexWithError(trans('admin.messages.error'));
        }

        return $result;
    }

    /**
     * @return array{search: mixed, sortBy: string, sortDir: string, perPage: int, sort_by: string, sort_dir: string, per_page: int, page: int}
     */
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
            ->route('admin.temple-event-category.index')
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

    /**
     * @param  iterable<int, TempleEventCategoryEntity>  $entities
     * @return array<int, string>
     */
    private function resolveUserNames(iterable $entities): array
    {
        $userIds = [];

        foreach ($entities as $entity) {
            if (! $entity instanceof TempleEventCategoryEntity) {
                continue;
            }

            $audit = $entity->getAudit();
            if ($audit->getCreatedBy() !== null) {
                $userIds[] = $audit->getCreatedBy();
            }
            if ($audit->getUpdatedBy() !== null) {
                $userIds[] = $audit->getUpdatedBy();
            }
        }

        $uniqueIds = array_values(array_unique($userIds));

        return $uniqueIds === []
            ? []
            : User::query()
                ->whereIn('id', $uniqueIds)
                ->pluck('username', 'id')
                ->all();
    }

    /**
     * @param  array<int, string>  $userNames
     */
    private function mapEntityToViewModel(TempleEventCategoryEntity $entity, array $userNames = []): TempleEventCategoryViewModel
    {
        $audit = $entity->getAudit();
        $createdBy = $audit->getCreatedBy();
        $updatedBy = $audit->getUpdatedBy();

        return TempleEventCategoryViewModel::fromEntity(
            entity: $entity,
            createdBy: $createdBy !== null ? ($userNames[$createdBy] ?? null) : null,
            updatedBy: $updatedBy !== null ? ($userNames[$updatedBy] ?? null) : null,
        );
    }
}
