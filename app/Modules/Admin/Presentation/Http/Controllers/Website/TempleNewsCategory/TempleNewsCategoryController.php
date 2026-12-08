<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNewsCategory;

use App\Http\Controllers\Controller;
use App\Models\TempleNews;
use App\Models\User;
use App\Modules\Admin\Application\Services\TempleNewsCategory\TempleNewsCategoryDataTableService;
use App\Modules\Admin\Application\Services\TempleNewsCategory\TempleNewsCategoryService;
use App\Modules\Admin\Application\UseCases\TempleNewsCategory\CreateTempleNewsCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleNewsCategory\DeleteTempleNewsCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleNewsCategory\GetAllTempleNewsCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleNewsCategory\GetTempleNewsCategoryDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleNewsCategory\UpdateTempleNewsCategoryUseCase;
use App\Modules\Admin\Domain\Entities\TempleNewsCategory as TempleNewsCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleNewsCategory\TempleNewsCategoryRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleNewsCategory\TempleNewsCategoryViewModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Controller handling administration actions for Temple News Categories.
 */
class TempleNewsCategoryController extends Controller
{
    private const SORT_COLUMN_MAP = [
        'newsCategoryName' => 'news_category_name',
        'news_category_name' => 'news_category_name',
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
        private readonly CreateTempleNewsCategoryUseCase $createTempleNewsCategoryUseCase,
        private readonly GetAllTempleNewsCategoryUseCase $getAllTempleNewsCategoryUseCase,
        private readonly GetTempleNewsCategoryDetailUseCase $getTempleNewsCategoryDetailUseCase,
        private readonly UpdateTempleNewsCategoryUseCase $updateTempleNewsCategoryUseCase,
        private readonly DeleteTempleNewsCategoryUseCase $deleteTempleNewsCategoryUseCase,
        private readonly TempleNewsCategoryService $service,
        private readonly TempleNewsCategoryDataTableService $dataTableService,
    ) {}

    public function index(Request $request): Response|JsonResponse
    {
        $isInertiaRequest = $request->header('X-Inertia') === 'true';

        if (! $isInertiaRequest && ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json')) {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = $this->resolveFilters($request);
        $paginator = $this->getAllTempleNewsCategoryUseCase->execute($filters);
        $userNames = $this->resolveUserNames($paginator->items());

        $paginator->through(
            fn (TempleNewsCategoryEntity $entity): TempleNewsCategoryViewModel => $this->mapEntityToViewModel($entity, $userNames)
        );

        $stats = $this->service->getStats();

        return Inertia::render('admin/temple-news-category/index', [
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
                'index' => route('admin.temple-news-category.index'),
                'create' => route('admin.temple-news-category.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/temple-news-category/create', [
            'urls' => [
                'index' => route('admin.temple-news-category.index'),
                'store' => route('admin.temple-news-category.store'),
            ],
        ]);
    }

    public function store(TempleNewsCategoryRequest $request): RedirectResponse
    {
        try {
            $entity = $this->createTempleNewsCategoryUseCase->execute($request->validated());

            $response = redirect()
                ->route('admin.temple-news-category.detail', $entity->getId())
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException $e) {
            $response = $this->redirectBackWithError($e->getMessage());
        } catch (\Throwable $e) {
            $this->logError('Failed to store temple news category', $e);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function detail(int $id): Response|RedirectResponse
    {
        return $this->withLoadedCategory($id, function (TempleNewsCategoryEntity $entity) use ($id): Response {
            $userNames = $this->resolveUserNames([$entity]);

            return Inertia::render('admin/temple-news-category/show', [
                'item' => $this->mapEntityToViewModel($entity, $userNames),
                'urls' => [
                    'index' => route('admin.temple-news-category.index'),
                    'update' => route('admin.temple-news-category.update', $id),
                    'deleteConfirmation' => route('admin.temple-news-category.confirmDelete', $id),
                ],
            ]);
        }, 'Failed to load temple news category detail');
    }

    public function update(TempleNewsCategoryRequest $request, int $id): RedirectResponse
    {
        try {
            $result = $this->updateTempleNewsCategoryUseCase->execute($id, $request->validated());

            $response = $result->isDirty
                ? redirect()
                    ->route('admin.temple-news-category.detail', $id)
                    ->with([
                        'type' => 'success',
                        'message' => trans('admin.messages.updated'),
                    ])
                : redirect()
                    ->route('admin.temple-news-category.detail', $id)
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
            $this->logError('Failed to update temple news category', $e, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        return $this->withLoadedCategory($id, function (TempleNewsCategoryEntity $entity) use ($id): Response {
            $userNames = $this->resolveUserNames([$entity]);

            $newsItems = TempleNews::query()
                ->where('category_id', $entity->getId())
                ->orderBy('title')
                ->get(['id', 'title'])
                ->map(fn (TempleNews $news): array => [
                    'id' => $news->id,
                    'title' => $news->title,
                ])
                ->values();

            return Inertia::render('admin/temple-news-category/delete', [
                'item' => $this->mapEntityToViewModel($entity, $userNames),
                'newsItems' => $newsItems,
                'urls' => [
                    'index' => route('admin.temple-news-category.index'),
                    'delete' => route('admin.temple-news-category.delete', $id),
                ],
            ]);
        }, 'Failed to load delete confirmation for temple news category');
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteTempleNewsCategoryUseCase->execute($id);

            $response = redirect()
                ->route('admin.temple-news-category.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (NotFoundException) {
            $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $e) {
            $this->logError('Failed to delete temple news category', $e, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    /**
     * @param  callable(TempleNewsCategoryEntity): Response  $onLoaded
     */
    private function withLoadedCategory(int $id, callable $onLoaded, string $errorLogMessage): Response|RedirectResponse
    {
        try {
            $entity = $this->getTempleNewsCategoryDetailUseCase->execute($id);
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
            ->route('admin.temple-news-category.index')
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
     * @param  iterable<int, TempleNewsCategoryEntity>  $entities
     * @return array<int, string>
     */
    private function resolveUserNames(iterable $entities): array
    {
        $userIds = [];

        foreach ($entities as $entity) {
            if (! $entity instanceof TempleNewsCategoryEntity) {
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
    private function mapEntityToViewModel(TempleNewsCategoryEntity $entity, array $userNames = []): TempleNewsCategoryViewModel
    {
        $audit = $entity->getAudit();
        $createdBy = $audit->getCreatedBy();
        $updatedBy = $audit->getUpdatedBy();

        return TempleNewsCategoryViewModel::fromEntity(
            entity: $entity,
            createdBy: $createdBy !== null ? ($userNames[$createdBy] ?? null) : null,
            updatedBy: $updatedBy !== null ? ($userNames[$updatedBy] ?? null) : null,
        );
    }
}
