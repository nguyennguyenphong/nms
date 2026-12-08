<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\DharmaVoice;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Admin\Application\Services\DharmaVoice\DharmaVoiceDataTableService;
use App\Modules\Admin\Application\Services\DharmaVoice\DharmaVoiceMediaHelper;
use App\Modules\Admin\Application\Services\DharmaVoice\DharmaVoiceService;
use App\Modules\Admin\Application\UseCases\DharmaVoice\CreateDharmaVoiceUseCase;
use App\Modules\Admin\Application\UseCases\DharmaVoice\DeleteDharmaVoiceUseCase;
use App\Modules\Admin\Application\UseCases\DharmaVoice\GetAllDharmaVoiceUseCase;
use App\Modules\Admin\Application\UseCases\DharmaVoice\GetDharmaVoiceDetailUseCase;
use App\Modules\Admin\Application\UseCases\DharmaVoice\UpdateDharmaVoiceUseCase;
use App\Modules\Admin\Application\UseCases\DharmaVoiceCategory\GetAllDharmaVoiceCategoryUseCase;
use App\Modules\Admin\Application\UseCases\Monastic\GetAllMonasticUseCase;
use App\Modules\Admin\Domain\Entities\DharmaVoice as DharmaVoiceEntity;
use App\Modules\Admin\Domain\Entities\DharmaVoiceCategory as DharmaVoiceCategoryEntity;
use App\Modules\Admin\Domain\Enums\DharmaVoiceMediaType;
use App\Modules\Admin\Domain\Enums\PublicationStatus;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\DharmaVoice\DharmaVoiceRequest;
use App\Modules\Admin\Presentation\ViewModels\DharmaVoice\DharmaVoiceViewModel;
use App\Modules\Admin\Presentation\ViewModels\DharmaVoiceCategory\DharmaVoiceCategoryViewModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Controller handling administration actions for Dharma Voices.
 */
class DharmaVoiceController extends Controller
{
    private const SORT_COLUMN_MAP = [
        'title' => 'title',
        'slug' => 'slug',
        'type' => 'type',
        'status' => 'status',
        'viewCount' => 'view_count',
        'view_count' => 'view_count',
        'isFeatured' => 'is_featured',
        'is_featured' => 'is_featured',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    public function __construct(
        private readonly CreateDharmaVoiceUseCase $createDharmaVoiceUseCase,
        private readonly GetAllDharmaVoiceUseCase $getAllDharmaVoiceUseCase,
        private readonly GetDharmaVoiceDetailUseCase $getDharmaVoiceDetailUseCase,
        private readonly UpdateDharmaVoiceUseCase $updateDharmaVoiceUseCase,
        private readonly DeleteDharmaVoiceUseCase $deleteDharmaVoiceUseCase,
        private readonly GetAllDharmaVoiceCategoryUseCase $getAllDharmaVoiceCategoryUseCase,
        private readonly GetAllMonasticUseCase $getAllMonasticUseCase,
        private readonly DharmaVoiceDataTableService $dataTableService,
        private readonly DharmaVoiceService $service,
        private readonly DharmaVoiceMediaHelper $mediaHelper,
    ) {}

    public function index(Request $request): Response|JsonResponse
    {
        $isInertiaRequest = $request->header('X-Inertia') === 'true';

        if (! $isInertiaRequest && ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json')) {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = $this->resolveFilters($request);
        $paginator = $this->getAllDharmaVoiceUseCase->execute($filters);
        $userNames = $this->resolveUserNames($paginator->items());

        $paginator->through(
            fn (DharmaVoiceEntity $entity): DharmaVoiceViewModel => $this->mapEntityToViewModel($entity, $userNames)
        );

        $stats = $this->service->getStats();

        return Inertia::render('admin/dharma-voice/index', [
            'voices' => $paginator,
            'categories' => $this->getCategoryViewModels(),
            'mediaTypes' => DharmaVoiceMediaType::toSelectOptions(),
            'statuses' => PublicationStatus::toSelectOptions(),
            'totalVoices' => $stats['total'],
            'totalActive' => $stats['active'],
            'totalHidden' => $stats['hidden'],
            'totalDeletedData' => $stats['deleted'],
            'filters' => [
                'search' => $filters['search'],
                'categoryId' => $filters['category_id'],
                'type' => $filters['type'],
                'status' => $filters['status'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
                'page' => $filters['page'],
            ],
            'urls' => [
                'index' => route('admin.dharma-voice.index'),
                'create' => route('admin.dharma-voice.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/dharma-voice/create', [
            'categories' => $this->getCategoryViewModels(),
            'monastics' => $this->getMonasticOptions(),
            'mediaTypes' => DharmaVoiceMediaType::toSelectOptions(),
            'statuses' => PublicationStatus::toSelectOptions(),
            'urls' => [
                'index' => route('admin.dharma-voice.index'),
                'store' => route('admin.dharma-voice.store'),
            ],
        ]);
    }

    public function store(DharmaVoiceRequest $request): RedirectResponse
    {
        try {
            $data = $this->mediaHelper->prepareStorePayload($request);
            $entity = $this->createDharmaVoiceUseCase->execute($data);

            $response = redirect()
                ->route('admin.dharma-voice.detail', $entity->getId())
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException|\InvalidArgumentException $e) {
            $response = $this->redirectBackWithError($e->getMessage());
        } catch (\Throwable $e) {
            $this->logError('Failed to store dharma voice', $e);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function detail(int $id): Response|RedirectResponse
    {
        return $this->withLoadedVoice($id, function (DharmaVoiceEntity $entity) use ($id): Response {
            $userNames = $this->resolveUserNames([$entity]);

            return Inertia::render('admin/dharma-voice/show', [
                'item' => $this->mapEntityToViewModel($entity, $userNames),
                'categories' => $this->getCategoryViewModels(),
                'monastics' => $this->getMonasticOptions(),
                'mediaTypes' => DharmaVoiceMediaType::toSelectOptions(),
                'statuses' => PublicationStatus::toSelectOptions(),
                'urls' => [
                    'index' => route('admin.dharma-voice.index'),
                    'update' => route('admin.dharma-voice.update', $id),
                    'deleteConfirmation' => route('admin.dharma-voice.confirmDelete', $id),
                ],
            ]);
        }, 'Failed to load dharma voice detail');
    }

    public function update(DharmaVoiceRequest $request, int $id): RedirectResponse
    {
        try {
            $existing = $this->getDharmaVoiceDetailUseCase->execute($id);
            $data = $this->mediaHelper->prepareUpdatePayload(
                $request,
                $existing->getMediaUrl(),
                $existing->getThumbnail(),
            );

            $result = $this->updateDharmaVoiceUseCase->execute($id, $data);

            $response = $result->isDirty
                ? redirect()
                    ->route('admin.dharma-voice.detail', $id)
                    ->with([
                        'type' => 'success',
                        'message' => trans('admin.messages.updated'),
                    ])
                : redirect()
                    ->route('admin.dharma-voice.detail', $id)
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
            $this->logError('Failed to update dharma voice', $e, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        return $this->withLoadedVoice($id, function (DharmaVoiceEntity $entity) use ($id): Response {
            $userNames = $this->resolveUserNames([$entity]);

            return Inertia::render('admin/dharma-voice/delete', [
                'item' => $this->mapEntityToViewModel($entity, $userNames),
                'urls' => [
                    'index' => route('admin.dharma-voice.index'),
                    'delete' => route('admin.dharma-voice.delete', $id),
                ],
            ]);
        }, 'Failed to load delete confirmation for dharma voice');
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteDharmaVoiceUseCase->execute($id);

            $response = redirect()
                ->route('admin.dharma-voice.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (NotFoundException) {
            $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $e) {
            $this->logError('Failed to delete dharma voice', $e, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    /**
     * @param  callable(DharmaVoiceEntity): Response  $onLoaded
     */
    private function withLoadedVoice(int $id, callable $onLoaded, string $errorLogMessage): Response|RedirectResponse
    {
        try {
            $entity = $this->getDharmaVoiceDetailUseCase->execute($id);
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
     * @return array{search: ?string, category_id: ?string, type: ?string, status: ?string, sortBy: string, sortDir: string, perPage: int, sort_by: string, sort_dir: string, per_page: int, page: int}
     */
    private function resolveFilters(Request $request): array
    {
        $rawSearch = $request->query('search');
        $trimmedSearch = is_string($rawSearch) ? trim($rawSearch) : '';
        $search = $trimmedSearch !== '' ? $trimmedSearch : null;

        $categoryId = $request->query('categoryId', $request->query('category_id'));
        $type = $request->query('type');
        $status = $request->query('status');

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
            'category_id' => is_string($categoryId) && $categoryId !== '' ? $categoryId : null,
            'type' => is_string($type) && $type !== '' ? $type : null,
            'status' => is_string($status) && $status !== '' ? $status : null,
            'sortBy' => $camelSortKey,
            'sortDir' => $sortDir,
            'perPage' => $perPage,
            'sort_by' => $dbSortColumn,
            'sort_dir' => $sortDir,
            'per_page' => $perPage,
            'page' => $page,
        ];
    }

    /**
     * @return array<int, DharmaVoiceCategoryViewModel>
     */
    private function getCategoryViewModels(): array
    {
        /** @var array<int, DharmaVoiceCategoryEntity> $categories */
        $categories = $this->getAllDharmaVoiceCategoryUseCase->execute([], false);

        return array_values(array_map(
            static fn (DharmaVoiceCategoryEntity $cat): DharmaVoiceCategoryViewModel => DharmaVoiceCategoryViewModel::fromEntity($cat),
            $categories
        ));
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    private function getMonasticOptions(): array
    {
        $monastics = $this->getAllMonasticUseCase->execute();

        return array_values(array_map(
            static fn ($m): array => [
                'value' => (string) $m->getId(),
                'label' => $m->getDharmaName() ?: ($m->getFullName() ?? ''),
            ],
            $monastics
        ));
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
            ->route('admin.dharma-voice.index')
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
     * @param  iterable<int, DharmaVoiceEntity>  $entities
     * @return array<int, string>
     */
    private function resolveUserNames(iterable $entities): array
    {
        $userIds = [];

        foreach ($entities as $entity) {
            if (! $entity instanceof DharmaVoiceEntity) {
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
    private function mapEntityToViewModel(DharmaVoiceEntity $entity, array $userNames = []): DharmaVoiceViewModel
    {
        $audit = $entity->getAudit();
        $createdBy = $audit->getCreatedBy();
        $updatedBy = $audit->getUpdatedBy();

        return DharmaVoiceViewModel::fromEntity(
            entity: $entity,
            createdBy: $createdBy !== null ? ($userNames[$createdBy] ?? null) : null,
            updatedBy: $updatedBy !== null ? ($userNames[$updatedBy] ?? null) : null,
        );
    }
}
