<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Retreat;

use App\Modules\Admin\Application\Services\Retreat\RetreatDataTableService;
use App\Modules\Admin\Application\Services\Retreat\RetreatService;
use App\Modules\Admin\Application\UseCases\Retreat\CreateRetreatUseCase;
use App\Modules\Admin\Application\UseCases\Retreat\DeleteRetreatUseCase;
use App\Modules\Admin\Application\UseCases\Retreat\GetAllRetreatUseCase;
use App\Modules\Admin\Application\UseCases\Retreat\GetRetreatDetailUseCase;
use App\Modules\Admin\Application\UseCases\Retreat\UpdateRetreatUseCase;
use App\Modules\Admin\Application\UseCases\RetreatCategory\GetAllRetreatCategoryUseCase;
use App\Modules\Admin\Domain\Enums\RetreatStatus;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\Retreat\RetreatRequest;
use App\Modules\Admin\Presentation\ViewModels\Retreat\RetreatViewModel;
use App\Modules\Admin\Presentation\ViewModels\RetreatCategory\RetreatCategoryViewModel;
use App\Modules\Common\Infrastructure\Support\MediaStorage;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Controller handling administration actions for Retreats.
 */
class RetreatController extends Controller
{
    /**
     * @var array<string, string>
     */
    private const SORT_COLUMN_MAP = [
        'retreatName' => 'retreat_name',
        'retreat_name' => 'retreat_name',
        'slug' => 'slug',
        'startTime' => 'start_time',
        'start_time' => 'start_time',
        'endTime' => 'end_time',
        'end_time' => 'end_time',
        'maxParticipants' => 'max_participants',
        'max_participants' => 'max_participants',
        'feeAmount' => 'fee_amount',
        'fee_amount' => 'fee_amount',
        'status' => 'status',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    public function __construct(
        private readonly CreateRetreatUseCase $createUseCase,
        private readonly GetAllRetreatUseCase $getAllUseCase,
        private readonly GetRetreatDetailUseCase $getDetailUseCase,
        private readonly UpdateRetreatUseCase $updateUseCase,
        private readonly DeleteRetreatUseCase $deleteUseCase,
        private readonly GetAllRetreatCategoryUseCase $getAllCategoryUseCase,
        private readonly RetreatDataTableService $dataTableService,
        private readonly RetreatService $service,
    ) {}

    public function index(Request $request): Response|JsonResponse
    {
        $isInertiaRequest = $request->header('X-Inertia') === 'true';

        if (! $isInertiaRequest && ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json')) {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = $this->resolveFilters($request);
        $paginator = $this->getAllUseCase->execute($filters);
        $retreats = $paginator->through(fn ($entity) => RetreatViewModel::fromEntity($entity));
        $stats = $this->service->getStats();

        return Inertia::render('admin/retreat/index', [
            'retreats' => $retreats,
            'totalRetreats' => $stats['total'],
            'totalActive' => $stats['active'],
            'totalDeleted' => $stats['deleted'],
            'totalHidden' => $stats['hidden'],
            'totalOngoing' => $stats['ongoing'],
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
                'page' => $filters['page'],
            ],
            'urls' => [
                'index' => route('admin.retreat.index'),
                'create' => route('admin.retreat.create'),
            ],
        ]);
    }

    /**
     * Backward-compatible alias for index.
     */
    public function showViewListRetreat(Request $request): Response|JsonResponse
    {
        return $this->index($request);
    }

    public function create(): Response
    {
        return Inertia::render('admin/retreat/create', [
            'categories' => $this->getCategoryViewModels(),
            'retreatStatuses' => RetreatStatus::toSelectOptions(),
            'urls' => [
                'index' => route('admin.retreat.index'),
                'store' => route('admin.retreat.store'),
            ],
        ]);
    }

    public function store(RetreatRequest $request): RedirectResponse
    {
        $uploadedFiles = [];
        $data = $this->prepareStoreMedia($request, $uploadedFiles);

        try {
            $entity = $this->createUseCase->execute($data);

            $response = redirect()
                ->route('admin.retreat.detail', $entity->getId())
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException|\InvalidArgumentException $exception) {
            $this->cleanupUploadedFiles($uploadedFiles);
            $response = $this->redirectBackWithError($exception->getMessage());
        } catch (\Throwable $exception) {
            $this->cleanupUploadedFiles($uploadedFiles);
            $this->logError('Failed to store retreat', $exception);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function detail(int $id): Response|RedirectResponse
    {
        return $this->withLoadedRetreat($id, function ($entity) use ($id): Response {
            return Inertia::render('admin/retreat/show', [
                'item' => RetreatViewModel::fromEntity($entity),
                'categories' => $this->getCategoryViewModels(),
                'retreatStatuses' => RetreatStatus::toSelectOptions(),
                'urls' => [
                    'index' => route('admin.retreat.index'),
                    'update' => route('admin.retreat.update', $id),
                    'deleteConfirmation' => route('admin.retreat.confirmDelete', $id),
                ],
            ]);
        }, 'Failed to load retreat detail');
    }

    public function update(RetreatRequest $request, int $id): RedirectResponse
    {
        $uploadedFiles = [];
        $filesToDeleteOnCommit = [];
        $data = $this->prepareUpdateMedia($request, $id, $uploadedFiles, $filesToDeleteOnCommit);

        try {
            $result = $this->updateUseCase->execute($id, $data);

            if ($result->isDirty) {
                $this->scheduleFilesDeletion($filesToDeleteOnCommit);
            } else {
                $this->cleanupUploadedFiles($uploadedFiles);
            }

            $response = $result->isDirty
                ? redirect()
                    ->route('admin.retreat.detail', $id)
                    ->with([
                        'type' => 'success',
                        'message' => trans('admin.messages.updated'),
                    ])
                : redirect()
                    ->route('admin.retreat.detail', $id)
                    ->with([
                        'type' => 'info',
                        'message' => trans('admin.messages.noChanges'),
                    ]);
        } catch (ConcurrencyException) {
            $this->cleanupUploadedFiles($uploadedFiles);
            $response = $this->redirectBackWithError(trans('admin.messages.concurrency'));
        } catch (BusinessException|\InvalidArgumentException $exception) {
            $this->cleanupUploadedFiles($uploadedFiles);
            $response = $this->redirectBackWithError($exception->getMessage());
        } catch (NotFoundException) {
            $this->cleanupUploadedFiles($uploadedFiles);
            $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->cleanupUploadedFiles($uploadedFiles);
            $this->logError('Failed to update retreat', $exception, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        return $this->withLoadedRetreat($id, function ($entity) use ($id): Response {
            return Inertia::render('admin/retreat/delete', [
                'item' => RetreatViewModel::fromEntity($entity),
                'urls' => [
                    'index' => route('admin.retreat.index'),
                    'delete' => route('admin.retreat.delete', $id),
                ],
            ]);
        }, 'Failed to load delete confirmation for retreat');
    }

    /**
     * @param  callable(mixed): Response  $onLoaded
     */
    private function withLoadedRetreat(int $id, callable $onLoaded, string $errorLogMessage): Response|RedirectResponse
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

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($id);

            $response = redirect()
                ->route('admin.retreat.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (NotFoundException) {
            $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $exception) {
            $this->logError('Failed to delete retreat', $exception, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    /**
     * @return array<int, RetreatCategoryViewModel>
     */
    private function getCategoryViewModels(): array
    {
        $categories = $this->getAllCategoryUseCase->execute([], false);
        $items = $categories instanceof LengthAwarePaginator
            ? $categories->items()
            : $categories;

        return array_map(
            fn ($entity) => RetreatCategoryViewModel::fromEntity($entity),
            $items
        );
    }

    /**
     * @param  list<string>  $uploadedFiles
     * @return array<string, mixed>
     */
    private function prepareStoreMedia(RetreatRequest $request, array &$uploadedFiles): array
    {
        $data = $request->validated();

        $uploadService = app(\App\Modules\Admin\Application\Services\RichEditor\RichEditorUploadService::class);
        foreach (['thumbnail', 'banner', 'avatar'] as $field) {
            if ($request->hasFile($field)) {
                $preset = match ($field) {
                    'banner' => \App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor::PRESET_BANNER,
                    'avatar' => \App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor::PRESET_AVATAR,
                    default => \App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor::PRESET_THUMBNAIL,
                };
                $stored = $uploadService->store($request->file($field), 'image', 'retreats', $preset);
                $publicUrl = MediaStorage::toPublicUrl($stored['path']);
                $data[$field] = $publicUrl;
                $uploadedFiles[] = $publicUrl;
            } elseif (! isset($data[$field]) || ! is_string($data[$field]) || str_starts_with($data[$field], '{')) {
                unset($data[$field]);
            }
        }

        return $data;
    }

    /**
     * @param  list<string>  $uploadedFiles
     * @param  list<string>  $filesToDeleteOnCommit
     * @return array<string, mixed>
     */
    private function prepareUpdateMedia(
        RetreatRequest $request,
        int $id,
        array &$uploadedFiles,
        array &$filesToDeleteOnCommit
    ): array {
        $data = $request->validated();
        $existing = null;

        try {
            $existing = $this->getDetailUseCase->execute($id);
        } catch (\Throwable) {
            // Handled downstream by updateUseCase if not found
        }

        $fieldMap = [
            'thumbnail' => ['remove_thumbnail', $existing?->getThumbnail()],
            'banner' => ['remove_banner', $existing?->getBanner()],
            'avatar' => ['remove_avatar', $existing?->getAvatar()],
        ];

        foreach ($fieldMap as $field => [$removeKey, $existingPath]) {
            $data[$field] = $this->resolveUpdatedMediaField(
                $request,
                $data,
                $field,
                $removeKey,
                $existingPath,
                $uploadedFiles,
                $filesToDeleteOnCommit
            );
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  list<string>  $uploadedFiles
     * @param  list<string>  $filesToDeleteOnCommit
     */
    private function resolveUpdatedMediaField(
        RetreatRequest $request,
        array $data,
        string $field,
        string $removeKey,
        ?string $existingPath,
        array &$uploadedFiles,
        array &$filesToDeleteOnCommit
    ): ?string {
        $resolvedPath = $existingPath;

        if ($request->hasFile($field)) {
            $uploaded = $request->file($field);

            if (! ($uploaded instanceof UploadedFile && $this->isSameFile($uploaded, $existingPath))) {
                $preset = match ($field) {
                    'banner' => \App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor::PRESET_BANNER,
                    'avatar' => \App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor::PRESET_AVATAR,
                    default => \App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor::PRESET_THUMBNAIL,
                };
                $stored = app(\App\Modules\Admin\Application\Services\RichEditor\RichEditorUploadService::class)
                    ->store($uploaded, 'image', 'retreats', $preset);
                $resolvedPath = MediaStorage::toPublicUrl($stored['path']);
                $uploadedFiles[] = $resolvedPath;

                if (! empty($existingPath)) {
                    $filesToDeleteOnCommit[] = $existingPath;
                }
            }
        } elseif ($data[$removeKey] ?? false) {
            if (! empty($existingPath)) {
                $filesToDeleteOnCommit[] = $existingPath;
            }
            $resolvedPath = null;
        }

        return $resolvedPath;
    }

    /**
     * @param  list<string>  $files
     */
    private function scheduleFilesDeletion(array $files): void
    {
        if ($files === []) {
            return;
        }

        DB::afterCommit(static function () use ($files): void {
            foreach ($files as $path) {
                MediaStorage::deletePublicUrl($path);
            }
        });
    }

    /**
     * @param  list<string>  $uploadedFiles
     */
    private function cleanupUploadedFiles(array $uploadedFiles): void
    {
        foreach ($uploadedFiles as $path) {
            MediaStorage::deletePublicUrl($path);
        }
    }

    private function isSameFile(UploadedFile $uploaded, ?string $existingPath): bool
    {
        $cleanPath = MediaStorage::cleanPublicPath($existingPath);
        if ($cleanPath === null) {
            return false;
        }

        $diskPath = Storage::disk('public')->path($cleanPath);

        return file_exists($diskPath)
            && md5_file($uploaded->getRealPath()) === md5_file($diskPath);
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
            ->route('admin.retreat.index')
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
