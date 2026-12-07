<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleEvent;

use App\Http\Controllers\Controller;
use App\Models\TempleInfo;
use App\Modules\Admin\Application\Services\TempleEvent\TempleEventDataTableService;
use App\Modules\Admin\Application\Services\TempleEvent\TempleEventService;
use App\Modules\Admin\Application\UseCases\TempleEvent\CreateTempleEventUseCase;
use App\Modules\Admin\Application\UseCases\TempleEvent\DeleteTempleEventUseCase;
use App\Modules\Admin\Application\UseCases\TempleEvent\GetAllTempleEventUseCase;
use App\Modules\Admin\Application\UseCases\TempleEvent\GetTempleEventDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleEvent\UpdateTempleEventUseCase;
use App\Modules\Admin\Application\UseCases\TempleEventCategory\GetTempleEventCategoryUseCase;
use App\Modules\Admin\Domain\Enums\EventStatus;
use App\Modules\Admin\Domain\Enums\EventType;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleEvent\TempleEventRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleEvent\TempleEventViewModel;
use App\Modules\Admin\Presentation\ViewModels\TempleEventCategory\TempleEventCategoryViewModel;
use App\Support\MediaStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class TempleEventController extends Controller
{
    /**
     * @var array<string, string>
     */
    private const SORT_COLUMN_MAP = [
        'title' => 'title',
        'slug' => 'slug',
        'eventType' => 'event_type',
        'event_type' => 'event_type',
        'startDate' => 'start_date',
        'start_date' => 'start_date',
        'endDate' => 'end_date',
        'end_date' => 'end_date',
        'status' => 'status',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    private const STORAGE_PREFIX = 'storage/';

    public function __construct(
        private readonly CreateTempleEventUseCase $createTempleEventUseCase,
        private readonly GetAllTempleEventUseCase $getAllTempleEventUseCase,
        private readonly GetTempleEventDetailUseCase $getTempleEventDetailUseCase,
        private readonly UpdateTempleEventUseCase $updateTempleEventUseCase,
        private readonly DeleteTempleEventUseCase $deleteTempleEventUseCase,
        private readonly GetTempleEventCategoryUseCase $getTempleEventCategoryUseCase,
        private readonly TempleEventService $service,
        private readonly TempleEventDataTableService $dataTableService,
    ) {}

    public function index(Request $request): Response|JsonResponse
    {
        $isInertiaRequest = $request->header('X-Inertia') === 'true';

        if (! $isInertiaRequest && ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json')) {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = $this->resolveFilters($request);
        $paginator = $this->getAllTempleEventUseCase->execute($filters);
        $events = $paginator->through(fn ($entity) => TempleEventViewModel::fromEntity($entity));
        $stats = $this->service->getStats();

        return Inertia::render('admin/temple-event/index', [
            'events' => $events,
            'totalEvents' => $stats['total'],
            'totalActive' => $stats['active'],
            'totalDeleted' => $stats['deleted'],
            'totalHidden' => $stats['hidden'],
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
                'page' => $filters['page'],
            ],
            'urls' => [
                'index' => route('admin.temple-event.index'),
                'create' => route('admin.temple-event.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        $categoriesViewModel = $this->getCategoryViewModels();
        $templeInfo = TempleInfo::query()->first(['contact_person', 'phone', 'email']);
        $contactRequired = ! $templeInfo
            || (blank($templeInfo->contact_person) && blank($templeInfo->phone) && blank($templeInfo->email));

        return Inertia::render('admin/temple-event/create', [
            'categories' => $categoriesViewModel,
            'eventTypes' => EventType::toSelectOptions(),
            'eventStatuses' => EventStatus::toSelectOptions(),
            'defaultContact' => [
                'contact_person' => $templeInfo?->contact_person ?? '',
                'contact_phone' => $templeInfo?->phone ?? '',
                'contact_email' => $templeInfo?->email ?? '',
            ],
            'contactRequired' => $contactRequired,
            'urls' => [
                'index' => route('admin.temple-event.index'),
                'store' => route('admin.temple-event.store'),
            ],
        ]);
    }

    public function detail(int $id): Response|RedirectResponse
    {
        try {
            $entity = $this->getTempleEventDetailUseCase->execute($id);

            return Inertia::render('admin/temple-event/show', [
                'item' => TempleEventViewModel::fromEntity($entity),
                'categories' => $this->getCategoryViewModels(),
                'eventTypes' => EventType::toSelectOptions(),
                'eventStatuses' => EventStatus::toSelectOptions(),
                'urls' => [
                    'index' => route('admin.temple-event.index'),
                    'update' => route('admin.temple-event.update', $id),
                    'deleteConfirmation' => route('admin.temple-event.confirmDelete', $id),
                ],
            ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $e) {
            $this->logError('Failed to load temple event detail', $e, ['id' => $id]);

            return $this->redirectIndexWithError(trans('admin.messages.error'));
        }
    }

    public function store(TempleEventRequest $request): RedirectResponse
    {
        $data = $this->prepareStoreMedia($request);

        try {
            $entity = $this->createTempleEventUseCase->execute($data);

            $response = redirect()
                ->route('admin.temple-event.detail', $entity->getId())
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.created'),
                ]);
        } catch (BusinessException $e) {
            $response = $this->redirectBackWithError($e->getMessage());
        } catch (\Throwable $e) {
            $this->logError('Failed to store temple event', $e);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function update(TempleEventRequest $request, int $id): RedirectResponse
    {
        $data = $this->prepareUpdateMedia($request, $id);

        try {
            $result = $this->updateTempleEventUseCase->execute($id, $data);

            $response = $result->isDirty
                ? redirect()
                    ->route('admin.temple-event.detail', $id)
                    ->with([
                        'type' => 'success',
                        'message' => trans('admin.messages.updated'),
                    ])
                : redirect()
                    ->route('admin.temple-event.detail', $id)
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
            $this->logError('Failed to update temple event', $e, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        try {
            $entity = $this->getTempleEventDetailUseCase->execute($id);

            return Inertia::render('admin/temple-event/delete', [
                'item' => TempleEventViewModel::fromEntity($entity),
                'urls' => [
                    'index' => route('admin.temple-event.index'),
                    'delete' => route('admin.temple-event.delete', $id),
                ],
            ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $e) {
            $this->logError('Failed to load delete confirmation for temple event', $e, ['id' => $id]);

            return $this->redirectIndexWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteTempleEventUseCase->execute($id);

            $response = redirect()
                ->route('admin.temple-event.index')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.messages.deleted'),
                ]);
        } catch (NotFoundException) {
            $response = $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $e) {
            $this->logError('Failed to delete temple event', $e, ['id' => $id]);
            $response = $this->redirectBackWithError(trans('admin.messages.error'));
        }

        return $response;
    }

    /**
     * @return array<int, TempleEventCategoryViewModel>
     */
    private function getCategoryViewModels(): array
    {
        return array_map(
            fn ($entity) => TempleEventCategoryViewModel::fromEntity($entity),
            $this->getTempleEventCategoryUseCase->execute()
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareStoreMedia(TempleEventRequest $request): array
    {
        $data = $request->validated();

        foreach (['thumbnail', 'banner'] as $field) {
            if ($request->hasFile($field)) {
                $path = MediaStorage::store($request->file($field), 'temple-events');
                $data[$field] = self::STORAGE_PREFIX.$path;
            } elseif (! isset($data[$field]) || ! is_string($data[$field]) || str_starts_with($data[$field], '{')) {
                unset($data[$field]);
            }
        }

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareUpdateMedia(TempleEventRequest $request, int $id): array
    {
        $data = $request->validated();
        $existing = null;

        try {
            $existing = $this->getTempleEventDetailUseCase->execute($id);
        } catch (\Throwable) {
            // Handled downstream by updateUseCase if not found
        }

        $data['thumbnail'] = $this->resolveUpdatedMediaField(
            $request,
            $data,
            'thumbnail',
            'remove_thumbnail',
            $existing?->getThumbnail()
        );
        $data['banner'] = $this->resolveUpdatedMediaField(
            $request,
            $data,
            'banner',
            'remove_banner',
            $existing?->getBanner()
        );

        if ($data['thumbnail'] === null && ! array_key_exists('thumbnail', $data)) {
            unset($data['thumbnail']);
        }
        if ($data['banner'] === null && ! array_key_exists('banner', $data)) {
            unset($data['banner']);
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function resolveUpdatedMediaField(
        TempleEventRequest $request,
        array $data,
        string $field,
        string $removeKey,
        ?string $existingPath
    ): ?string {
        $resolvedPath = $existingPath;

        if ($request->hasFile($field)) {
            $uploaded = $request->file($field);

            if (! ($uploaded instanceof UploadedFile && $this->isSameFile($uploaded, $existingPath))) {
                $storedPath = MediaStorage::store($uploaded, 'temple-events');
                $resolvedPath = self::STORAGE_PREFIX.$storedPath;
            }
        } elseif ($data[$removeKey] ?? false) {
            $resolvedPath = null;
        }

        return $resolvedPath;
    }

    private function isSameFile(UploadedFile $uploaded, ?string $existingPath): bool
    {
        if (empty($existingPath)) {
            return false;
        }

        $cleanPath = ltrim(str_replace(self::STORAGE_PREFIX, '', $existingPath), '/');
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
            ->route('admin.temple-event.index')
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
