<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\RetreatCategory;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Models\TempleRetreat;
use App\Modules\Admin\Application\Services\RetreatCategory\RetreatCategoryDataTableService;
use App\Modules\Admin\Application\Services\RetreatCategory\RetreatCategoryService;
use App\Modules\Admin\Application\UseCases\RetreatCategory\CreateRetreatCategoryUseCase;
use App\Modules\Admin\Application\UseCases\RetreatCategory\DeleteRetreatCategoryUseCase;
use App\Modules\Admin\Application\UseCases\RetreatCategory\GetAllRetreatCategoryUseCase;
use App\Modules\Admin\Application\UseCases\RetreatCategory\GetRetreatCategoryDetailUseCase;
use App\Modules\Admin\Application\UseCases\RetreatCategory\UpdateRetreatCategoryUseCase;
use App\Modules\Admin\Domain\Entities\RetreatCategory as RetreatCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\RetreatCategory\RetreatCategoryRequest;
use App\Modules\Admin\Presentation\ViewModels\RetreatCategory\RetreatCategoryViewModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Controller handling administration actions for Retreat Categories.
 */
class RetreatCategoryController extends Controller
{
    private const SORT_COLUMN_MAP = [
        'retreatCategoryName' => 'retreat_category_name',
        'retreat_category_name' => 'retreat_category_name',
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
        private readonly CreateRetreatCategoryUseCase $createUseCase,
        private readonly GetAllRetreatCategoryUseCase $getAllUseCase,
        private readonly GetRetreatCategoryDetailUseCase $getDetailUseCase,
        private readonly UpdateRetreatCategoryUseCase $updateUseCase,
        private readonly DeleteRetreatCategoryUseCase $deleteUseCase,
        private readonly RetreatCategoryService $service,
        private readonly RetreatCategoryDataTableService $dataTableService,
    ) {}

    public function index(Request $request): Response|JsonResponse
    {
        $isInertiaRequest = $request->header('X-Inertia') === 'true';

        if (! $isInertiaRequest && ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json')) {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = $this->resolveFilters($request);
        $paginator = $this->getAllUseCase->execute($filters, true);
        $paginator->through(fn (RetreatCategoryEntity $entity): RetreatCategoryViewModel => RetreatCategoryViewModel::fromEntity($entity));

        $stats = $this->service->getStats();

        return Inertia::render('admin/retreat-category/index', [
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
                'index' => route('admin.retreat-category.index'),
                'create' => route('admin.retreat-category.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/retreat-category/create', [
            'urls' => [
                'index' => route('admin.retreat-category.index'),
                'store' => route('admin.retreat-category.store'),
            ],
        ]);
    }

    public function store(RetreatCategoryRequest $request): RedirectResponse
    {
        try {
            $entity = $this->createUseCase->execute($request->validated());

            $response = redirect()
                ->route('admin.retreat-category.detail', $entity->getId())
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException|\InvalidArgumentException $exception) {
            $response = $this->redirectBackWithError($exception->getMessage());
        } catch (\Throwable $exception) {
            $this->logError('Failed to store retreat category', $exception);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function detail(int $id): Response|RedirectResponse
    {
        return $this->withLoadedCategory($id, function (RetreatCategoryEntity $entity) use ($id): Response {
            return Inertia::render('admin/retreat-category/show', [
                'item' => RetreatCategoryViewModel::fromEntity($entity),
                'urls' => [
                    'index' => route('admin.retreat-category.index'),
                    'update' => route('admin.retreat-category.update', $id),
                    'deleteConfirmation' => route('admin.retreat-category.confirmDelete', $id),
                ],
            ]);
        }, 'Failed to load retreat category detail');
    }

    public function update(RetreatCategoryRequest $request, int $id): RedirectResponse
    {
        try {
            $result = $this->updateUseCase->execute($id, $request->validated());

            $response = $result->isDirty
                ? redirect()
                    ->route('admin.retreat-category.detail', $id)
                    ->with([
                        'type' => 'success',
                        'message' => trans('admin.messages.updated'),
                    ])
                : redirect()
                    ->route('admin.retreat-category.detail', $id)
                    ->with([
                        'type' => 'info',
                        'message' => trans('admin.messages.noChanges'),
                    ]);
        } catch (ConcurrencyException) {
            $response = $this->redirectBackWithError(trans('admin.messages.concurrency'));
        } catch (BusinessException|\InvalidArgumentException $exception) {
            $response = $this->redirectBackWithError($exception->getMessage());
        } catch (NotFoundException) {
            $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to update retreat category', $exception, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        return $this->withLoadedCategory($id, function (RetreatCategoryEntity $entity) use ($id): Response {
            $retreats = TempleRetreat::query()
                ->where('retreat_category_id', $entity->getId())
                ->orderBy('retreat_name')
                ->get(['id', 'retreat_name'])
                ->map(fn (TempleRetreat $retreat): array => [
                    'id' => $retreat->id,
                    'title' => $retreat->retreat_name,
                ])
                ->values();

            return Inertia::render('admin/retreat-category/delete', [
                'item' => RetreatCategoryViewModel::fromEntity($entity),
                'retreats' => $retreats,
                'urls' => [
                    'index' => route('admin.retreat-category.index'),
                    'delete' => route('admin.retreat-category.delete', $id),
                ],
            ]);
        }, 'Failed to load delete confirmation for retreat category');
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($id);

            $response = redirect()
                ->route('admin.retreat-category.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (NotFoundException) {
            $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to delete retreat category', $exception, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    /**
     * @param  callable(RetreatCategoryEntity): Response  $onLoaded
     */
    private function withLoadedCategory(int $id, callable $onLoaded, string $errorLogMessage): Response|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);
            $result = $onLoaded($entity);
        } catch (NotFoundException) {
            $result = $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError($errorLogMessage, $exception, ['id' => $id]);
            $result = $this->redirectIndexWithError(trans('admin.messages.error'));
        }

        return $result;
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
            ->route('admin.retreat-category.index')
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
