<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\DharmaVoiceCategory;

use App\Models\DharmaVoice;
use App\Models\User;
use App\Modules\Admin\Application\Services\DharmaVoiceCategory\DharmaVoiceCategoryDataTableService;
use App\Modules\Admin\Application\Services\DharmaVoiceCategory\DharmaVoiceCategoryService;
use App\Modules\Admin\Application\UseCases\DharmaVoiceCategory\CreateDharmaVoiceCategoryUseCase;
use App\Modules\Admin\Application\UseCases\DharmaVoiceCategory\DeleteDharmaVoiceCategoryUseCase;
use App\Modules\Admin\Application\UseCases\DharmaVoiceCategory\GetAllDharmaVoiceCategoryUseCase;
use App\Modules\Admin\Application\UseCases\DharmaVoiceCategory\GetDharmaVoiceCategoryDetailUseCase;
use App\Modules\Admin\Application\UseCases\DharmaVoiceCategory\UpdateDharmaVoiceCategoryUseCase;
use App\Modules\Admin\Domain\Entities\DharmaVoiceCategory as DharmaVoiceCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\DharmaVoiceCategory\DharmaVoiceCategoryRequest;
use App\Modules\Admin\Presentation\ViewModels\DharmaVoiceCategory\DharmaVoiceCategoryViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Controller handling administration actions for Dharma Voice Categories.
 */
class DharmaVoiceCategoryController extends Controller
{
    private const SORT_COLUMN_MAP = [
        'dharmaCategoryName' => 'dharma_category_name',
        'dharma_category_name' => 'dharma_category_name',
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
        private readonly CreateDharmaVoiceCategoryUseCase $createDharmaVoiceCategoryUseCase,
        private readonly GetAllDharmaVoiceCategoryUseCase $getAllDharmaVoiceCategoryUseCase,
        private readonly GetDharmaVoiceCategoryDetailUseCase $getDharmaVoiceCategoryDetailUseCase,
        private readonly UpdateDharmaVoiceCategoryUseCase $updateDharmaVoiceCategoryUseCase,
        private readonly DeleteDharmaVoiceCategoryUseCase $deleteDharmaVoiceCategoryUseCase,
        private readonly DharmaVoiceCategoryService $service,
        private readonly DharmaVoiceCategoryDataTableService $dataTableService,
    ) {}

    public function index(Request $request): Response|JsonResponse
    {
        $isInertiaRequest = $request->header('X-Inertia') === 'true';

        if (! $isInertiaRequest && ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json')) {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = $this->resolveFilters($request);
        $paginator = $this->getAllDharmaVoiceCategoryUseCase->execute($filters);
        $userNames = $this->resolveUserNames($paginator->items());

        $paginator->through(
            fn (DharmaVoiceCategoryEntity $entity): DharmaVoiceCategoryViewModel => $this->mapEntityToViewModel($entity, $userNames)
        );

        $stats = $this->service->getStats();

        return Inertia::render('admin/dharma-voice-category/index', [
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
                'index' => route('admin.dharma-voice-category.index'),
                'create' => route('admin.dharma-voice-category.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/dharma-voice-category/create', [
            'urls' => [
                'index' => route('admin.dharma-voice-category.index'),
                'store' => route('admin.dharma-voice-category.store'),
            ],
        ]);
    }

    public function store(DharmaVoiceCategoryRequest $request): RedirectResponse
    {
        try {
            $entity = $this->createDharmaVoiceCategoryUseCase->execute($request->validated());

            $response = redirect()
                ->route('admin.dharma-voice-category.detail', $entity->getId())
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException|\InvalidArgumentException $exception) {
            $response = $this->redirectBackWithError($exception->getMessage());
        } catch (\Throwable $exception) {
            $this->logError('Failed to store dharma voice category', $exception);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function detail(int $id): Response|RedirectResponse
    {
        return $this->withLoadedCategory($id, function (DharmaVoiceCategoryEntity $entity) use ($id): Response {
            $userNames = $this->resolveUserNames([$entity]);

            return Inertia::render('admin/dharma-voice-category/show', [
                'item' => $this->mapEntityToViewModel($entity, $userNames),
                'urls' => [
                    'index' => route('admin.dharma-voice-category.index'),
                    'update' => route('admin.dharma-voice-category.update', $id),
                    'deleteConfirmation' => route('admin.dharma-voice-category.confirmDelete', $id),
                ],
            ]);
        }, 'Failed to load dharma voice category detail');
    }

    public function update(DharmaVoiceCategoryRequest $request, int $id): RedirectResponse
    {
        try {
            $result = $this->updateDharmaVoiceCategoryUseCase->execute($id, $request->validated());

            $response = $result->isDirty
                ? redirect()
                    ->route('admin.dharma-voice-category.detail', $id)
                    ->with([
                        'type' => 'success',
                        'message' => trans('admin.messages.updated'),
                    ])
                : redirect()
                    ->route('admin.dharma-voice-category.detail', $id)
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
            $this->logError('Failed to update dharma voice category', $exception, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        return $this->withLoadedCategory($id, function (DharmaVoiceCategoryEntity $entity) use ($id): Response {
            $userNames = $this->resolveUserNames([$entity]);

            $voices = DharmaVoice::query()
                ->where('category_id', $entity->getId())
                ->orderBy('title')
                ->get(['id', 'title'])
                ->map(fn (DharmaVoice $voice): array => [
                    'id' => $voice->id,
                    'title' => $voice->title,
                ])
                ->values();

            return Inertia::render('admin/dharma-voice-category/delete', [
                'item' => $this->mapEntityToViewModel($entity, $userNames),
                'voices' => $voices,
                'urls' => [
                    'index' => route('admin.dharma-voice-category.index'),
                    'delete' => route('admin.dharma-voice-category.delete', $id),
                ],
            ]);
        }, 'Failed to load delete confirmation for dharma voice category');
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteDharmaVoiceCategoryUseCase->execute($id);

            $response = redirect()
                ->route('admin.dharma-voice-category.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (NotFoundException) {
            $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to delete dharma voice category', $exception, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    /**
     * @param  callable(DharmaVoiceCategoryEntity): Response  $onLoaded
     */
    private function withLoadedCategory(int $id, callable $onLoaded, string $errorLogMessage): Response|RedirectResponse
    {
        try {
            $entity = $this->getDharmaVoiceCategoryDetailUseCase->execute($id);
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
            ->route('admin.dharma-voice-category.index')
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
     * @param  iterable<int, DharmaVoiceCategoryEntity>  $entities
     * @return array<int, string>
     */
    private function resolveUserNames(iterable $entities): array
    {
        $userIds = [];

        foreach ($entities as $entity) {
            if (! $entity instanceof DharmaVoiceCategoryEntity) {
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
    private function mapEntityToViewModel(DharmaVoiceCategoryEntity $entity, array $userNames = []): DharmaVoiceCategoryViewModel
    {
        $audit = $entity->getAudit();
        $createdBy = $audit->getCreatedBy();
        $updatedBy = $audit->getUpdatedBy();

        return DharmaVoiceCategoryViewModel::fromEntity(
            entity: $entity,
            createdBy: $createdBy !== null ? ($userNames[$createdBy] ?? null) : null,
            updatedBy: $updatedBy !== null ? ($userNames[$updatedBy] ?? null) : null,
        );
    }
}
