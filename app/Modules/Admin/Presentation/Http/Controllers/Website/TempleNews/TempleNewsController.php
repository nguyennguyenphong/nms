<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNews;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Models\TempleNewsCategory;
use App\Models\User;
use App\Modules\Admin\Application\Services\TempleNews\TempleNewsDataTableService;
use App\Modules\Admin\Application\Services\TempleNews\TempleNewsMediaHelper;
use App\Modules\Admin\Application\Services\TempleNews\TempleNewsService;
use App\Modules\Admin\Application\UseCases\TempleNews\CreateTempleNewsUseCase;
use App\Modules\Admin\Application\UseCases\TempleNews\DeleteTempleNewsUseCase;
use App\Modules\Admin\Application\UseCases\TempleNews\GetAllTempleNewsUseCase;
use App\Modules\Admin\Application\UseCases\TempleNews\GetTempleNewsDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleNews\UpdateTempleNewsUseCase;
use App\Modules\Admin\Application\UseCases\TempleNewsCategory\GetAllTempleNewsCategoryUseCase;
use App\Modules\Admin\Domain\Entities\TempleNews as TempleNewsEntity;
use App\Modules\Admin\Domain\Entities\TempleNewsCategory as TempleNewsCategoryEntity;
use App\Modules\Admin\Domain\Enums\NewsPriority;
use App\Modules\Admin\Domain\Enums\PublicationStatus;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleNews\TempleNewsRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleNews\TempleNewsViewModel;
use App\Modules\Admin\Presentation\ViewModels\TempleNewsCategory\TempleNewsCategoryViewModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Controller handling administration actions for Temple News.
 */
class TempleNewsController extends Controller
{
    private const SORT_COLUMN_MAP = [
        'title' => 'title',
        'slug' => 'slug',
        'categoryId' => 'category_id',
        'category_id' => 'category_id',
        'priorityLevel' => 'priority_level',
        'priority_level' => 'priority_level',
        'status' => 'status',
        'viewCount' => 'view_count',
        'view_count' => 'view_count',
        'publishedAt' => 'published_at',
        'published_at' => 'published_at',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    public function __construct(
        private readonly CreateTempleNewsUseCase $createTempleNewsUseCase,
        private readonly GetAllTempleNewsUseCase $getAllTempleNewsUseCase,
        private readonly GetTempleNewsDetailUseCase $getTempleNewsDetailUseCase,
        private readonly UpdateTempleNewsUseCase $updateTempleNewsUseCase,
        private readonly DeleteTempleNewsUseCase $deleteTempleNewsUseCase,
        private readonly GetAllTempleNewsCategoryUseCase $getAllCategoryUseCase,
        private readonly TempleNewsService $service,
        private readonly TempleNewsDataTableService $dataTableService,
        private readonly TempleNewsMediaHelper $mediaHelper,
    ) {}

    public function index(Request $request): Response|JsonResponse
    {
        $isInertiaRequest = $request->header('X-Inertia') === 'true';

        if (! $isInertiaRequest && ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json')) {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = $this->resolveFilters($request);
        $paginator = $this->getAllTempleNewsUseCase->execute($filters);
        $userNames = $this->resolveUserNames($paginator->items());
        $categoryNames = $this->resolveCategoryNames($paginator->items());

        $paginator->through(
            fn (TempleNewsEntity $entity): TempleNewsViewModel => $this->mapEntityToViewModel($entity, $userNames, $categoryNames)
        );

        $stats = $this->service->getStats();

        return Inertia::render('admin/temple-news/index', [
            'news' => $paginator,
            'categories' => $this->getCategoryViewModels(),
            'newsStatuses' => PublicationStatus::toSelectOptions(),
            'newsPriorities' => NewsPriority::toSelectOptions(),
            'totalNews' => $stats['total'],
            'totalActive' => $stats['active'],
            'totalHidden' => $stats['hidden'],
            'totalDeletedData' => $stats['deleted'],
            'filters' => [
                'search' => $filters['search'],
                'categoryId' => $filters['category_id'],
                'status' => $filters['status'],
                'priorityLevel' => $filters['priority_level'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
                'page' => $filters['page'],
            ],
            'urls' => [
                'index' => route('admin.temple-news.index'),
                'create' => route('admin.temple-news.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/temple-news/create', [
            'categories' => $this->getCategoryViewModels(),
            'newsStatuses' => PublicationStatus::toSelectOptions(),
            'newsPriorities' => NewsPriority::toSelectOptions(),
            'urls' => [
                'index' => route('admin.temple-news.index'),
                'store' => route('admin.temple-news.store'),
            ],
        ]);
    }

    public function detail(int $id): Response|RedirectResponse
    {
        try {
            $entity = $this->getTempleNewsDetailUseCase->execute($id);
            $userNames = $this->resolveUserNames([$entity]);
            $categoryNames = $this->resolveCategoryNames([$entity]);

            return Inertia::render('admin/temple-news/show', [
                'item' => $this->mapEntityToViewModel($entity, $userNames, $categoryNames),
                'categories' => $this->getCategoryViewModels(),
                'newsStatuses' => PublicationStatus::toSelectOptions(),
                'newsPriorities' => NewsPriority::toSelectOptions(),
                'urls' => [
                    'index' => route('admin.temple-news.index'),
                    'update' => route('admin.temple-news.update', $id),
                    'deleteConfirmation' => route('admin.temple-news.confirmDelete', $id),
                ],
            ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to load temple news detail', $exception, ['id' => $id]);

            return $this->redirectIndexWithError(trans('admin.messages.error'));
        }
    }

    public function store(TempleNewsRequest $request): RedirectResponse
    {
        $data = $this->mediaHelper->prepareStorePayload($request);

        try {
            $entity = $this->createTempleNewsUseCase->execute($data);

            return redirect()
                ->route('admin.temple-news.detail', $entity->getId())
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException $exception) {
            return $this->redirectBackWithError($exception->getMessage());
        } catch (\Throwable $exception) {
            $this->logError('Failed to store temple news', $exception);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function update(TempleNewsRequest $request, int $id): RedirectResponse
    {
        $existing = null;
        try {
            $existing = $this->getTempleNewsDetailUseCase->execute($id);
        } catch (\Throwable) {
            // Handled downstream by updateTempleNewsUseCase if missing
        }

        $data = $this->mediaHelper->prepareUpdatePayload(
            $request,
            $existing?->getThumbnail(),
            $existing?->getBanner(),
        );

        try {
            $result = $this->updateTempleNewsUseCase->execute($id, $data);

            $response = $result->isDirty
                ? redirect()
                    ->route('admin.temple-news.detail', $id)
                    ->with([
                        'type' => 'success',
                        'message' => trans('admin.messages.updated'),
                    ])
                : redirect()
                    ->route('admin.temple-news.detail', $id)
                    ->with([
                        'type' => 'info',
                        'message' => trans('admin.messages.noChanges'),
                    ]);
        } catch (ConcurrencyException) {
            $response = $this->redirectBackWithError(trans('admin.messages.concurrency'));
        } catch (BusinessException $exception) {
            $response = $this->redirectBackWithError($exception->getMessage());
        } catch (NotFoundException) {
            $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to update temple news', $exception, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        try {
            $entity = $this->getTempleNewsDetailUseCase->execute($id);
            $userNames = $this->resolveUserNames([$entity]);
            $categoryNames = $this->resolveCategoryNames([$entity]);

            return Inertia::render('admin/temple-news/delete', [
                'item' => $this->mapEntityToViewModel($entity, $userNames, $categoryNames),
                'urls' => [
                    'index' => route('admin.temple-news.index'),
                    'delete' => route('admin.temple-news.delete', $id),
                ],
            ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to load delete confirmation for temple news', $exception, ['id' => $id]);

            return $this->redirectIndexWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteTempleNewsUseCase->execute($id);

            return redirect()
                ->route('admin.temple-news.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to delete temple news', $exception, ['id' => $id]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @return list<TempleNewsCategoryViewModel>
     */
    private function getCategoryViewModels(): array
    {
        return array_values(array_map(
            fn (TempleNewsCategoryEntity $entity): TempleNewsCategoryViewModel => TempleNewsCategoryViewModel::fromEntity($entity),
            $this->getAllCategoryUseCase->getAll()
        ));
    }

    /**
     * @return array{search: ?string, category_id: ?int, status: ?string, priority_level: ?int, sortBy: string, sortDir: string, perPage: int, sort_by: string, sort_dir: string, per_page: int, page: int}
     */
    private function resolveFilters(Request $request): array
    {
        $rawSearch = $request->query('search');
        $trimmedSearch = is_string($rawSearch) ? trim($rawSearch) : '';
        $search = $trimmedSearch !== '' ? $trimmedSearch : null;

        $categoryIdParam = $request->query('categoryId', $request->query('category_id'));
        $categoryId = is_numeric($categoryIdParam) ? (int) $categoryIdParam : null;

        $statusParam = $request->query('status');
        $status = is_string($statusParam) && PublicationStatus::tryFrom($statusParam) !== null ? $statusParam : null;

        $priorityParam = $request->query('priorityLevel', $request->query('priority_level'));
        $priorityLevel = is_numeric($priorityParam) && NewsPriority::tryFrom((int) $priorityParam) !== null
            ? (int) $priorityParam
            : null;

        $requestedSortBy = $request->query('sortBy', $request->query('sort_by', 'updated_at'));
        $requestedSortDir = $request->query('sortDir', $request->query('sort_dir', 'desc'));
        $requestedPerPage = $request->query('perPage', $request->query('per_page', '10'));
        $requestedPage = $request->query('page', '1');

        $hasValidSort = is_string($requestedSortBy) && isset(self::SORT_COLUMN_MAP[$requestedSortBy]);
        $dbSortColumn = $hasValidSort ? self::SORT_COLUMN_MAP[$requestedSortBy] : 'updated_at';
        $camelSortKey = $hasValidSort ? $requestedSortBy : 'updated_at';

        $sortDir = $requestedSortDir === 'asc' ? 'asc' : 'desc';
        $perPage = is_numeric($requestedPerPage) && in_array((int) $requestedPerPage, self::PER_PAGE_OPTIONS, true)
            ? (int) $requestedPerPage
            : 10;
        $page = is_numeric($requestedPage) ? max(1, (int) $requestedPage) : 1;

        return [
            'search' => $search,
            'category_id' => $categoryId,
            'status' => $status,
            'priority_level' => $priorityLevel,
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
            ->route('admin.temple-news.index')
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
     * @param  iterable<int, TempleNewsEntity>  $entities
     * @return array<int, string>
     */
    private function resolveUserNames(iterable $entities): array
    {
        $userIds = [];

        foreach ($entities as $entity) {
            if (! $entity instanceof TempleNewsEntity) {
                continue;
            }

            $audit = $entity->getAudit();
            if ($audit->getCreatedBy() !== null) {
                $userIds[] = $audit->getCreatedBy();
            }
            if ($audit->getUpdatedBy() !== null) {
                $userIds[] = $audit->getUpdatedBy();
            }
            if ($entity->getAuthorId() !== null) {
                $userIds[] = $entity->getAuthorId();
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
     * @param  iterable<int, TempleNewsEntity>  $entities
     * @return array<int, string>
     */
    private function resolveCategoryNames(iterable $entities): array
    {
        $categoryIds = [];

        foreach ($entities as $entity) {
            if ($entity instanceof TempleNewsEntity) {
                $categoryIds[] = $entity->getCategoryId();
            }
        }

        $uniqueIds = array_values(array_unique($categoryIds));

        return $uniqueIds === []
            ? []
            : TempleNewsCategory::query()
                ->whereIn('id', $uniqueIds)
                ->pluck('news_category_name', 'id')
                ->all();
    }

    /**
     * @param  array<int, string>  $userNames
     * @param  array<int, string>  $categoryNames
     */
    private function mapEntityToViewModel(
        TempleNewsEntity $entity,
        array $userNames = [],
        array $categoryNames = [],
    ): TempleNewsViewModel {
        $audit = $entity->getAudit();
        $createdBy = $audit->getCreatedBy();
        $updatedBy = $audit->getUpdatedBy();
        $authorId = $entity->getAuthorId();

        return TempleNewsViewModel::fromEntity(
            entity: $entity,
            createdBy: $createdBy !== null ? ($userNames[$createdBy] ?? null) : null,
            updatedBy: $updatedBy !== null ? ($userNames[$updatedBy] ?? null) : null,
            categoryName: $categoryNames[$entity->getCategoryId()] ?? $entity->getCategoryName(),
            authorName: $authorId !== null ? ($userNames[$authorId] ?? $entity->getAuthorName()) : $entity->getAuthorName(),
        );
    }
}
