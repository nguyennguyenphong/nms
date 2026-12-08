<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleScriptureCategory;

use App\Http\Controllers\Controller;
use App\Models\TempleScripture;
use App\Models\TempleScriptureCategory as TempleScriptureCategoryModel;
use App\Models\User;
use App\Modules\Admin\Application\Services\TempleScriptureCategory\TempleScriptureCategoryDataTableService;
use App\Modules\Admin\Application\Services\TempleScriptureCategory\TempleScriptureCategoryService;
use App\Modules\Admin\Application\UseCases\TempleScriptureCategory\CreateTempleScriptureCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleScriptureCategory\DeleteTempleScriptureCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleScriptureCategory\GetAllTempleScriptureCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleScriptureCategory\GetTempleScriptureCategoryDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleScriptureCategory\UpdateTempleScriptureCategoryUseCase;
use App\Modules\Admin\Domain\Entities\TempleScriptureCategory as TempleScriptureCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleScriptureCategory\TempleScriptureCategoryRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleScriptureCategory\TempleScriptureCategoryViewModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Controller handling administration actions for Temple Scripture Categories.
 */
class TempleScriptureCategoryController extends Controller
{
    private const SORT_COLUMN_MAP = [
        'scriptureCategoryName' => 'scripture_category_name',
        'scripture_category_name' => 'scripture_category_name',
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
        private readonly CreateTempleScriptureCategoryUseCase $createTempleScriptureCategoryUseCase,
        private readonly GetAllTempleScriptureCategoryUseCase $getAllTempleScriptureCategoryUseCase,
        private readonly GetTempleScriptureCategoryDetailUseCase $getTempleScriptureCategoryDetailUseCase,
        private readonly UpdateTempleScriptureCategoryUseCase $updateTempleScriptureCategoryUseCase,
        private readonly DeleteTempleScriptureCategoryUseCase $deleteTempleScriptureCategoryUseCase,
        private readonly TempleScriptureCategoryService $service,
        private readonly TempleScriptureCategoryDataTableService $dataTableService,
    ) {}

    public function index(Request $request): Response|JsonResponse
    {
        $isInertiaRequest = $request->header('X-Inertia') === 'true';

        if (! $isInertiaRequest && ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json')) {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = $this->resolveFilters($request);
        $paginator = $this->getAllTempleScriptureCategoryUseCase->execute($filters);
        $userNames = $this->resolveUserNames($paginator->items());

        $paginator->through(
            fn (TempleScriptureCategoryEntity $entity): TempleScriptureCategoryViewModel => $this->mapEntityToViewModel($entity, $userNames)
        );

        $stats = $this->service->getStats();

        return Inertia::render('admin/temple-scripture-category/index', [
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
                'index' => route('admin.temple-scripture-category.index'),
                'create' => route('admin.temple-scripture-category.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/temple-scripture-category/create', [
            'parentCategories' => $this->getParentCategoryOptions(),
            'urls' => [
                'index' => route('admin.temple-scripture-category.index'),
                'store' => route('admin.temple-scripture-category.store'),
            ],
        ]);
    }

    public function store(TempleScriptureCategoryRequest $request): RedirectResponse
    {
        try {
            $entity = $this->createTempleScriptureCategoryUseCase->execute($request->validated());

            $response = redirect()
                ->route('admin.temple-scripture-category.detail', $entity->getId())
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException|\InvalidArgumentException $e) {
            $response = $this->redirectBackWithError($e->getMessage());
        } catch (\Throwable $e) {
            $this->logError('Failed to store temple scripture category', $e);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function detail(int $id): Response|RedirectResponse
    {
        return $this->withLoadedCategory($id, function (TempleScriptureCategoryEntity $entity) use ($id): Response {
            $userNames = $this->resolveUserNames([$entity]);

            return Inertia::render('admin/temple-scripture-category/show', [
                'item' => $this->mapEntityToViewModel($entity, $userNames),
                'parentCategories' => $this->getParentCategoryOptions($id),
                'urls' => [
                    'index' => route('admin.temple-scripture-category.index'),
                    'update' => route('admin.temple-scripture-category.update', $id),
                    'deleteConfirmation' => route('admin.temple-scripture-category.confirmDelete', $id),
                ],
            ]);
        }, 'Failed to load temple scripture category detail');
    }

    public function update(TempleScriptureCategoryRequest $request, int $id): RedirectResponse
    {
        try {
            $result = $this->updateTempleScriptureCategoryUseCase->execute($id, $request->validated());

            $response = $result->isDirty
                ? redirect()
                    ->route('admin.temple-scripture-category.detail', $id)
                    ->with([
                        'type' => 'success',
                        'message' => trans('admin.messages.updated'),
                    ])
                : redirect()
                    ->route('admin.temple-scripture-category.detail', $id)
                    ->with([
                        'type' => 'info',
                        'message' => trans('admin.messages.noChanges'),
                    ]);
        } catch (ConcurrencyException) {
            $response = $this->redirectBackWithError(trans('admin.messages.concurrency'));
        } catch (BusinessException|\InvalidArgumentException $e) {
            $response = $this->redirectBackWithError($e->getMessage());
        } catch (NotFoundException) {
            $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $e) {
            $this->logError('Failed to update temple scripture category', $e, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        return $this->withLoadedCategory($id, function (TempleScriptureCategoryEntity $entity) use ($id): Response {
            $userNames = $this->resolveUserNames([$entity]);

            $childCategories = TempleScriptureCategoryModel::query()
                ->where('parent_id', $entity->getId())
                ->orderBy('scripture_category_name')
                ->get(['id', 'scripture_category_name'])
                ->map(fn (TempleScriptureCategoryModel $cat): array => [
                    'id' => $cat->id,
                    'title' => $cat->scripture_category_name,
                ])
                ->values();

            $scriptures = TempleScripture::query()
                ->where('category_id', $entity->getId())
                ->orderBy('title')
                ->get(['id', 'title'])
                ->map(fn (TempleScripture $scripture): array => [
                    'id' => $scripture->id,
                    'title' => $scripture->title,
                ])
                ->values();

            return Inertia::render('admin/temple-scripture-category/delete', [
                'item' => $this->mapEntityToViewModel($entity, $userNames),
                'childCategories' => $childCategories,
                'scriptures' => $scriptures,
                'urls' => [
                    'index' => route('admin.temple-scripture-category.index'),
                    'delete' => route('admin.temple-scripture-category.delete', $id),
                ],
            ]);
        }, 'Failed to load delete confirmation for temple scripture category');
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteTempleScriptureCategoryUseCase->execute($id);

            $response = redirect()
                ->route('admin.temple-scripture-category.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (NotFoundException) {
            $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $e) {
            $this->logError('Failed to delete temple scripture category', $e, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    /**
     * @return array<int, array{id: int, scripture_category_name: string, is_active: bool}>
     */
    private function getParentCategoryOptions(?int $excludeId = null): array
    {
        return TempleScriptureCategoryModel::query()
            ->when($excludeId !== null, fn ($query) => $query->where('id', '!=', $excludeId))
            ->orderBy('display_order')
            ->get(['id', 'scripture_category_name', 'is_active'])
            ->map(static fn (TempleScriptureCategoryModel $cat): array => [
                'id' => (int) $cat->id,
                'scripture_category_name' => (string) $cat->scripture_category_name,
                'is_active' => (bool) $cat->is_active,
            ])
            ->values()
            ->all();
    }

    /**
     * @param  callable(TempleScriptureCategoryEntity): Response  $onLoaded
     */
    private function withLoadedCategory(int $id, callable $onLoaded, string $errorLogMessage): Response|RedirectResponse
    {
        try {
            $entity = $this->getTempleScriptureCategoryDetailUseCase->execute($id);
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
            ->route('admin.temple-scripture-category.index')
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
     * @param  iterable<int, TempleScriptureCategoryEntity>  $entities
     * @return array<int, string>
     */
    private function resolveUserNames(iterable $entities): array
    {
        $userIds = [];

        foreach ($entities as $entity) {
            if (! $entity instanceof TempleScriptureCategoryEntity) {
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
    private function mapEntityToViewModel(
        TempleScriptureCategoryEntity $entity,
        array $userNames = [],
    ): TempleScriptureCategoryViewModel {
        $audit = $entity->getAudit();
        $createdBy = $audit->getCreatedBy();
        $updatedBy = $audit->getUpdatedBy();

        return TempleScriptureCategoryViewModel::fromEntity(
            entity: $entity,
            createdBy: $createdBy !== null ? ($userNames[$createdBy] ?? null) : null,
            updatedBy: $updatedBy !== null ? ($userNames[$updatedBy] ?? null) : null,
        );
    }
}
