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
    public function __construct(
        private readonly CreateTempleEventCategoryUseCase $createTempleEventCategoryUseCase,
        private readonly GetAllTempleEventCategoryUseCase $getAllTempleEventCategoryUseCase,
        private readonly GetTempleEventCategoryDetailUseCase $getTempleEventCategoryDetailUseCase,
        private readonly UpdateTempleEventCategoryUseCase $updateTempleEventCategoryUseCase,
        private readonly DeleteTempleEventCategoryUseCase $deleteTempleEventCategoryUseCase,
        private readonly TempleEventCategoryService $service,
        private readonly TempleEventCategoryDataTableService $dataTableService,
    ) {}

    /**
     * Display a paginated listing of temple event categories.
     */
    public function index(Request $request): Response|JsonResponse
    {
        $isInertiaRequest = $request->header('X-Inertia') === 'true';

        if (! $isInertiaRequest && ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json')) {
            return response()->json($this->dataTableService->handle($request));
        }

        $allowedSorts = [
            'event_category_name',
            'slug',
            'display_order',
            'is_active',
            'created_at',
            'updated_at',
        ];

        $perPageOptions = [10, 25, 50, 100];

        $requestedSortBy = $request->query('sort_by', 'updated_at');
        $requestedSortDirection = $request->query('sort_dir', 'desc');
        $requestedPerPage = $request->query('per_page', 10);
        $requestedPage = $request->query('page', 1);

        $sortBy = is_string($requestedSortBy)
            && in_array($requestedSortBy, $allowedSorts, true)
                ? $requestedSortBy
                : 'updated_at';

        $filters = [
            'search' => $request->query('search'),
            'sort_by' => $sortBy,
            'sort_dir' => $requestedSortDirection === 'desc' ? 'desc' : 'asc',
            'per_page' => is_numeric($requestedPerPage)
                && in_array((int) $requestedPerPage, $perPageOptions, true)
                    ? (int) $requestedPerPage
                    : 10,
            'page' => is_numeric($requestedPage)
                ? max(1, (int) $requestedPage)
                : 1,
        ];

        $paginator = $this->getAllTempleEventCategoryUseCase->execute($filters);
        $paginator->through(fn ($entity) => TempleEventCategoryViewModel::fromEntity($entity));

        $stats = $this->service->getStats();

        return Inertia::render('admin/temple-event-category/index', [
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
            'labels' => trans('admin.temple_event_categories'),
        ]);
    }

    /**
     * Show the form for creating a new temple event category.
     */
    public function create(): Response
    {
        return Inertia::render('admin/temple-event-category/create', [
            'urls' => [
                'index' => route('admin.temple-event-category.index'),
                'store' => route('admin.temple-event-category.store'),
            ],
            'labels' => trans('admin.temple_event_categories'),
        ]);
    }

    /**
     * Store a newly created temple event category in storage.
     */
    public function store(TempleEventCategoryRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $entity = $this->createTempleEventCategoryUseCase->execute($data);

            return redirect()
                ->route('admin.temple-event-category.detail', $entity->getId())
                ->with('toast', [
                    'type' => 'success',
                    'message' => trans('admin.components.message.success.created', ['resource' => 'danh mục sự kiện']),
                ]);
        } catch (BusinessException $e) {
            return back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => $e->getMessage(),
                ]);
        } catch (\Throwable $e) {
            Log::error('Failed to store temple event category', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => trans('admin.components.message.error.create_failed', ['resource' => 'danh mục sự kiện']),
                ]);
        }
    }

    /**
     * Display the specified temple event category detail/edit view (GET).
     */
    public function detail(int $id): Response|RedirectResponse
    {
        try {
            $entity = $this->getTempleEventCategoryDetailUseCase->execute($id);
            $viewModel = TempleEventCategoryViewModel::fromEntity($entity);

            return Inertia::render('admin/temple-event-category/show', [
                'item' => $viewModel,
                'urls' => [
                    'index' => route('admin.temple-event-category.index'),
                    'update' => route('admin.temple-event-category.update', $id),
                    'deleteConfirmation' => route('admin.temple-event-category.confirmDelete', $id),
                ],
                'labels' => trans('admin.temple_event_categories'),
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-event-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => trans('admin.components.message.error.not_found', ['resource' => 'danh mục sự kiện']),
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.temple-event-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => trans('admin.components.message.error.load_failed', ['resource' => 'danh mục sự kiện']),
                ]);
        }
    }

    /**
     * Update the specified temple event category in storage with optimistic locking (PUT).
     */
    public function update(TempleEventCategoryRequest $request, int $id): RedirectResponse
    {
        try {
            $data = $request->validated();
            $result = $this->updateTempleEventCategoryUseCase->execute($id, $data);

            if (! $result->isDirty) {
                return redirect()
                    ->route('admin.temple-event-category.detail', $id)
                    ->with('toast', [
                        'type' => 'info',
                        'message' => trans('admin.components.message.info.no_changes'),
                    ]);
            }

            return redirect()
                ->route('admin.temple-event-category.detail', $id)
                ->with('toast', [
                    'type' => 'success',
                    'message' => trans('admin.components.message.success.updated', ['resource' => 'danh mục sự kiện']),
                ]);
        } catch (ConcurrencyException $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => trans('admin.components.message.error.concurrency'),
                ]);
        } catch (BusinessException $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => $e->getMessage(),
                ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-event-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục sự kiện hoặc danh mục đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            Log::error('Failed to update temple event category', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Đã xảy ra lỗi hệ thống khi cập nhật danh mục. Vui lòng thử lại sau.',
                ]);
        }
    }

    /**
     * Display confirmation screen before deleting the event category.
     */
    public function confirmDelete(int $id): Response|RedirectResponse
    {
        try {
            $entity = $this->getTempleEventCategoryDetailUseCase->execute($id);
            $viewModel = TempleEventCategoryViewModel::fromEntity($entity);

            $events = TempleEvent::query()
                ->where('event_category_id', $entity->getId())
                ->orderBy('title')
                ->get(['title', 'id'])
                ->map(fn (TempleEvent $event): array => [
                    'id' => $event->id,
                    'title' => $event->title,
                ])
                ->values();

            return Inertia::render('admin/temple-event-category/delete', [
                'item' => $viewModel,
                'events' => $events,
                'urls' => [
                    'index' => route('admin.temple-event-category.index'),
                    'delete' => route('admin.temple-event-category.delete', $id),
                ],
                'labels' => trans('admin.temple_event_categories'),
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-event-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục sự kiện.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.temple-event-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin xóa danh mục.',
                ]);
        }
    }

    /**
     * Soft delete the specified event category (DELETE).
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteTempleEventCategoryUseCase->execute($id);

            return redirect()
                ->route('admin.temple-event-category.index')
                ->with('toast', [
                    'type' => 'success',
                    'message' => trans('admin.components.message.success.deleted', ['resource' => 'danh mục sự kiện']),
                ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-event-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục sự kiện hoặc danh mục đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            Log::error('Failed to delete temple event category', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()
                ->back()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Đã xảy ra lỗi hệ thống khi xóa danh mục. Vui lòng thử lại sau.',
                ]);
        }
    }
}
