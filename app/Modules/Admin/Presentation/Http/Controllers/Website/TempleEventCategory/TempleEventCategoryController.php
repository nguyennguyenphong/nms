<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleEventCategory;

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
use App\Modules\Admin\Application\Services\TempleEventCategory\TempleEventCategoryDataTableService;
use App\Modules\Admin\Application\Services\TempleEventCategory\TempleEventCategoryService;
use App\Http\Controllers\Controller;
use App\Models\TempleEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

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
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json') {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = [
            'search' => $request->query('search'),
            'sort_by' => $request->query('sort_by', 'display_order'),
            'sort_dir' => $request->query('sort_dir', 'asc'),
            'per_page' => (int) $request->query('per_page', 10),
            'page' => (int) $request->query('page', 1),
        ];

        $paginator = $this->getAllTempleEventCategoryUseCase->execute($filters);
        $paginator->through(fn ($entity) => TempleEventCategoryViewModel::fromEntity($entity));

        $totalCategories = $this->service->getTotalCategories();
        $totalActive = $this->service->getActiveTempleEventCategory();
        $totalHidden = $this->service->getHiddenTempleEventCategory();
        $totalDeletedData = $this->service->getTotalDeletedData();
        $currentTime = current_datetime();

        return view('pages.admin.temple-event-category.index', [
            'items' => $paginator,
            'categories' => $paginator,
            'templeEventCategories' => $paginator,
            'totalCategories' => $totalCategories,
            'totalActive' => $totalActive,
            'totalDeletedData' => $totalDeletedData,
            'totalHidden' => $totalHidden,
            'totalHiddenData' => $totalHidden,
            'currentTime' => $currentTime,
        ]);
    }

    /**
     * Show the form for creating a new temple event category.
     */
    public function create(): View
    {
        return view('pages.admin.temple-event-category.create');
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
                ->route('admin.temple-event-category.detail', $entity->getCode())
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Tạo mới danh mục sự kiện thành công.',
                ]);
        } catch (BusinessException $e) {
            return back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => $e->getMessage(),
                ]);
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Đã xảy ra lỗi khi tạo danh mục: '.$e->getMessage(),
                ]);
        }
    }

    /**
     * Display the specified temple event category detail/edit view (GET).
     */
    public function detail(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getTempleEventCategoryDetailUseCase->execute($code);
            $viewModel = TempleEventCategoryViewModel::fromEntity($entity);

            return view('pages.admin.temple-event-category.show', [
                'item' => $viewModel,
                'templeEventCategory' => $viewModel,
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-event-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục sự kiện hoặc danh mục đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.temple-event-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin danh mục sự kiện.',
                ]);
        }
    }

    /**
     * Update the specified temple event category in storage with optimistic locking (PUT).
     */
    public function update(TempleEventCategoryRequest $request, string $code): RedirectResponse
    {
        try {
            $data = $request->validated();
            $result = $this->updateTempleEventCategoryUseCase->execute($code, $data);

            if (! $result->isDirty) {
                return redirect()
                    ->route('admin.temple-event-category.detail', $code)
                    ->with('toast', [
                        'type' => 'info',
                        'message' => 'Không có dữ liệu nào thay đổi.',
                    ]);
            }

            return redirect()
                ->route('admin.temple-event-category.detail', $code)
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Cập nhật danh mục sự kiện thành công.',
                ]);
        } catch (ConcurrencyException $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.',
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
            return redirect()
                ->back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Đã xảy ra lỗi khi cập nhật: '.$e->getMessage(),
                ]);
        }
    }

    /**
     * Display confirmation screen before deleting the event category.
     */
    public function confirmDelete(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getTempleEventCategoryDetailUseCase->execute($code);
            $viewModel = TempleEventCategoryViewModel::fromEntity($entity);

            $events = TempleEvent::query()
                ->where('event_category_id', $entity->getId())
                ->get(['title', 'code']);

            return view('pages.admin.temple-event-category.delete', [
                'item' => $viewModel,
                'category' => $viewModel,
                'events' => $events,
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
    public function destroy(string $code): RedirectResponse
    {
        try {
            $this->deleteTempleEventCategoryUseCase->execute($code);

            return redirect()
                ->route('admin.temple-event-category.index')
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Xóa danh mục sự kiện thành công.',
                ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-event-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục sự kiện hoặc danh mục đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Đã xảy ra lỗi khi xóa danh mục: '.$e->getMessage(),
                ]);
        }
    }
}
