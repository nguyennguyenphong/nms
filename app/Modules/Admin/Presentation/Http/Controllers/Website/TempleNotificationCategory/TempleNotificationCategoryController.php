<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNotificationCategory;

use App\Http\Controllers\Controller;
use App\Models\TempleNotificationCampaign;
use App\Models\TempleNotificationCategory;
use App\Modules\Admin\Application\Services\TempleNotificationCategory\TempleNotificationCategoryDataTableService;
use App\Modules\Admin\Application\Services\TempleNotificationCategory\TempleNotificationCategoryService;
use App\Modules\Admin\Application\UseCases\TempleNotificationCategory\CreateTempleNotificationCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationCategory\DeleteTempleNotificationCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationCategory\GetAllTempleNotificationCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationCategory\GetTempleNotificationCategoryDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationCategory\UpdateTempleNotificationCategoryUseCase;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleNotificationCategory\TempleNotificationCategoryRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleNotificationCategory\TempleNotificationCategoryViewModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TempleNotificationCategoryController extends Controller
{
    public function __construct(
        private readonly CreateTempleNotificationCategoryUseCase $createTempleNotificationCategoryUseCase,
        private readonly GetAllTempleNotificationCategoryUseCase $getAllTempleNotificationCategoryUseCase,
        private readonly GetTempleNotificationCategoryDetailUseCase $getTempleNotificationCategoryDetailUseCase,
        private readonly UpdateTempleNotificationCategoryUseCase $updateTempleNotificationCategoryUseCase,
        private readonly DeleteTempleNotificationCategoryUseCase $deleteTempleNotificationCategoryUseCase,
        private readonly TempleNotificationCategoryService $service,
        private readonly TempleNotificationCategoryDataTableService $dataTableService,
    ) {}

    /**
     * Display a paginated listing of temple notification categories.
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
            'per_page' => $request->query('per_page', 10),
            'page' => (int) $request->query('page', 1),
        ];

        $paginator = $this->getAllTempleNotificationCategoryUseCase->execute($filters);
        $paginator->through(fn ($entity) => TempleNotificationCategoryViewModel::fromEntity($entity));

        $totalCategories = $this->service->getTotalCategories();
        $totalActive = $this->service->getActiveTempleNotificationCategory();
        $totalHidden = $this->service->getHiddenTempleNotificationCategory();
        $totalDeletedData = $this->service->getTotalDeletedData();
        $currentTime = current_datetime();

        return view('pages.admin.temple-notification-category.index', [
            'items' => $paginator,
            'categories' => $paginator,
            'templeNotificationCategories' => $paginator,
            'totalCategories' => $totalCategories,
            'totalActive' => $totalActive,
            'totalDeletedData' => $totalDeletedData,
            'totalHidden' => $totalHidden,
            'totalHiddenData' => $totalHidden,
            'currentTime' => $currentTime,
        ]);
    }

    /**
     * Show the form for creating a new temple notification category.
     */
    public function create(): View
    {
        $parentCategories = array_map(
            fn ($category) => TempleNotificationCategoryViewModel::fromEntity($category),
            $this->service->getAvailableParents()
        );

        return view('pages.admin.temple-notification-category.create', [
            'parentCategories' => $parentCategories,
        ]);
    }

    public function store(TempleNotificationCategoryRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $entity = $this->createTempleNotificationCategoryUseCase->execute($data);

            return redirect()
                ->route('admin.temple-notification-category.detail', $entity->getCode())
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Tạo mới danh mục thông báo thành công.',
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
     * Display the specified temple notification category detail/edit view (GET).
     */
    public function detail(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getTempleNotificationCategoryDetailUseCase->execute($code);
            $viewModel = TempleNotificationCategoryViewModel::fromEntity($entity);

            $parentCategories = array_map(
                fn ($category) => TempleNotificationCategoryViewModel::fromEntity($category),
                $this->service->getAvailableParents($viewModel->id)
            );

            return view('pages.admin.temple-notification-category.show', [
                'item' => $viewModel,
                'templeNotificationCategory' => $viewModel,
                'parentCategories' => $parentCategories,
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-notification-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục thông báo hoặc danh mục đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.temple-notification-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin danh mục thông báo.',
                ]);
        }
    }

    public function update(TempleNotificationCategoryRequest $request, string $code): RedirectResponse
    {
        try {
            $data = $request->validated();
            $result = $this->updateTempleNotificationCategoryUseCase->execute($code, $data);

            if (! $result->isDirty) {
                return redirect()
                    ->route('admin.temple-notification-category.detail', $code)
                    ->with('toast', [
                        'type' => 'info',
                        'message' => 'Không có dữ liệu nào thay đổi.',
                    ]);
            }

            return redirect()
                ->route('admin.temple-notification-category.detail', $code)
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Cập nhật danh mục thông báo thành công.',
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
                ->route('admin.temple-notification-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục thông báo hoặc danh mục đã bị xóa.',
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
     * Display confirmation screen before deleting the notification category.
     */
    public function confirmDelete(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getTempleNotificationCategoryDetailUseCase->execute($code);
            $viewModel = TempleNotificationCategoryViewModel::fromEntity($entity);

            $campaigns = TempleNotificationCampaign::query()
                ->where('notification_category_id', $entity->getId())
                ->get(['title', 'code']);
            $childCategories = TempleNotificationCategory::query()
                ->where('parent_id', $entity->getId())
                ->get(['id', 'code', 'notification_category_name']);

            return view('pages.admin.temple-notification-category.delete', [
                'item' => $viewModel,
                'category' => $viewModel,
                'templeNotificationCategory' => $viewModel,
                'campaigns' => $campaigns,
                'childCategories' => $childCategories,
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-notification-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục thông báo.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.temple-notification-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin xóa danh mục.',
                ]);
        }
    }

    /**
     * Soft delete the specified notification category (DELETE).
     */
    public function destroy(string $code): RedirectResponse
    {
        try {
            $this->deleteTempleNotificationCategoryUseCase->execute($code);

            return redirect()
                ->route('admin.temple-notification-category.index')
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Xóa danh mục thông báo thành công.',
                ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-notification-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục thông báo hoặc danh mục đã bị xóa.',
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
