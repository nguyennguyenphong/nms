<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleEventCategory;

use App\Http\Controllers\Controller;
use App\Models\TempleEvent;
use App\Modules\Admin\Application\Services\TempleEventCategory\TempleEventCategoryDataTableService;
use App\Modules\Admin\Application\Services\TempleEventCategory\TempleEventCategoryService;
use App\Modules\Admin\Application\UseCases\TempleEventCategory\CreateTempleEventCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleEventCategory\DeleteTempleEventCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleEventCategory\GetAllTempleEventCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleEventCategory\GetTempleEventCategoryDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleEventCategory\UpdateTempleEventCategoryUseCase;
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
    private const ALLOWED_SORTS = [
        'event_category_name',
        'slug',
        'display_order',
        'is_active',
        'created_at',
        'updated_at',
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
        $paginator->through(fn ($entity) => TempleEventCategoryViewModel::fromEntity($entity));

        $stats = $this->service->getStats();

        $response = [
            'categories' => $paginator,
            'totalCategories' => $stats['total'],
            'totalActive' => $stats['active'],
            'totalDeletedData' => $stats['deleted'],
            'totalHidden' => $stats['hidden'],
            'filters' => $filters,
            'urls' => [
                'index' => route('admin.temple-event-category.index'),
                'create' => route('admin.temple-event-category.create'),
            ],
        ];

        dd($response);

        return Inertia::render('admin/temple-event-category/index', $response);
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
        try {
            $entity = $this->getTempleEventCategoryDetailUseCase->execute($id);

            return Inertia::render('admin/temple-event-category/show', [
                'item' => TempleEventCategoryViewModel::fromEntity($entity),
                'urls' => [
                    'index' => route('admin.temple-event-category.index'),
                    'update' => route('admin.temple-event-category.update', $id),
                    'deleteConfirmation' => route('admin.temple-event-category.confirmDelete', $id),
                ],
            ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $e) {
            $this->logError('Failed to load temple event category detail', $e, ['id' => $id]);

            return $this->redirectIndexWithError(trans('admin.messages.error'));
        }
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
        try {
            $entity = $this->getTempleEventCategoryDetailUseCase->execute($id);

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
                'item' => TempleEventCategoryViewModel::fromEntity($entity),
                'events' => $events,
                'urls' => [
                    'index' => route('admin.temple-event-category.index'),
                    'delete' => route('admin.temple-event-category.delete', $id),
                ],
            ]);
        } catch (NotFoundException) {
            return $this->redirectIndexWithError(trans('admin.messages.notFound'));
        } catch (\Throwable $e) {
            $this->logError('Failed to load delete confirmation for temple event category', $e, ['id' => $id]);

            return $this->redirectIndexWithError(trans('admin.messages.error'));
        }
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
     * @return array{search: mixed, sort_by: string, sort_dir: string, per_page: int, page: int}
     */
    private function resolveFilters(Request $request): array
    {
        $requestedSortBy = $request->query('sort_by', 'updated_at');
        $requestedSortDirection = $request->query('sort_dir', 'desc');
        $requestedPerPage = $request->query('per_page', 10);
        $requestedPage = $request->query('page', 1);

        $sortBy = is_string($requestedSortBy) && in_array($requestedSortBy, self::ALLOWED_SORTS, true)
            ? $requestedSortBy
            : 'updated_at';

        $perPage = is_numeric($requestedPerPage) && in_array((int) $requestedPerPage, self::PER_PAGE_OPTIONS, true)
            ? (int) $requestedPerPage
            : 10;

        return [
            'search' => $request->query('search'),
            'sort_by' => $sortBy,
            'sort_dir' => $requestedSortDirection === 'desc' ? 'desc' : 'asc',
            'per_page' => $perPage,
            'page' => is_numeric($requestedPage) ? max(1, (int) $requestedPage) : 1,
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
}
