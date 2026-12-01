<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\RetreatCategory;

use App\Http\Controllers\Controller;
use App\Models\TempleRetreat;
use App\Modules\Admin\Application\Services\RetreatCategory\RetreatCategoryDataTableService;
use App\Modules\Admin\Application\Services\RetreatCategory\RetreatCategoryService;
use App\Modules\Admin\Application\UseCases\RetreatCategory\CreateRetreatCategoryUseCase;
use App\Modules\Admin\Application\UseCases\RetreatCategory\DeleteRetreatCategoryUseCase;
use App\Modules\Admin\Application\UseCases\RetreatCategory\GetAllRetreatCategoryUseCase;
use App\Modules\Admin\Application\UseCases\RetreatCategory\GetRetreatCategoryDetailUseCase;
use App\Modules\Admin\Application\UseCases\RetreatCategory\GetTotalDeletedRetreatCategoriesUseCase;
use App\Modules\Admin\Application\UseCases\RetreatCategory\GetTotalHiddenRetreatCategoriesUseCase;
use App\Modules\Admin\Application\UseCases\RetreatCategory\GetTotalRetreatCategoriesUseCase;
use App\Modules\Admin\Application\UseCases\RetreatCategory\UpdateRetreatCategoryUseCase;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\RetreatCategory\RetreatCategoryRequest;
use App\Modules\Admin\Presentation\ViewModels\RetreatCategory\RetreatCategoryViewModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller handling administration actions for Retreat Categories.
 */
class RetreatCategoryController extends Controller
{
    public function __construct(
        private readonly CreateRetreatCategoryUseCase $createUseCase,
        private readonly GetAllRetreatCategoryUseCase $getAllUseCase,
        private readonly GetRetreatCategoryDetailUseCase $getDetailUseCase,
        private readonly UpdateRetreatCategoryUseCase $updateUseCase,
        private readonly DeleteRetreatCategoryUseCase $deleteUseCase,
        private readonly GetTotalRetreatCategoriesUseCase $getTotalCategoriesUseCase,
        private readonly GetTotalDeletedRetreatCategoriesUseCase $getTotalDeletedCategoriesUseCase,
        private readonly GetTotalHiddenRetreatCategoriesUseCase $getTotalHiddenCategoriesUseCase,
        private readonly RetreatCategoryService $service,
        private readonly RetreatCategoryDataTableService $dataTableService,
    ) {}

    /**
     * Display a paginated listing of retreat categories (SSR Blade or JSON for DataTable).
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

        $paginator = $this->getAllUseCase->execute($filters, true);
        $paginator->through(fn ($entity) => RetreatCategoryViewModel::fromEntity($entity));

        $totalCategories = $this->service->getTotalCategories();
        $totalActive = $this->service->getTotalActiveCategories();
        $totalDeletedCategories = $this->service->getTotalDeletedCategories();
        $totalHiddenCategories = $this->service->getTotalHiddenCategories();
        $currentTime = current_datetime();

        return view('pages.admin.retreat-category.index', [
            'items' => $paginator,
            'categories' => $paginator,
            'retreatCategories' => $paginator,
            'totalCategories' => $totalCategories,
            'totalActive' => $totalActive,
            'totalDeletedCategories' => $totalDeletedCategories,
            'totalDeletedData' => $totalDeletedCategories,
            'totalHiddenCategories' => $totalHiddenCategories,
            'totalHidden' => $totalHiddenCategories,
            'totalHiddenData' => $totalHiddenCategories,
            'currentTime' => $currentTime,
        ]);
    }

    /**
     * Show the form for creating a new retreat category.
     */
    public function create(): View
    {
        return view('pages.admin.retreat-category.create');
    }

    /**
     * Store a newly created retreat category in storage.
     */
    public function store(RetreatCategoryRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $entity = $this->createUseCase->execute($data);

            return redirect()
                ->route('admin.retreat-category.detail', $entity->getId())
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Tạo mới danh mục khóa tu thành công.',
                ]);
        } catch (BusinessException|\InvalidArgumentException $e) {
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
                    'message' => 'Đã xảy ra lỗi khi tạo danh mục khóa tu: '.$e->getMessage(),
                ]);
        }
    }

    /**
     * Display the specified retreat category detail/edit view (GET).
     */
    public function detail(int $id): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);
            $viewModel = RetreatCategoryViewModel::fromEntity($entity);

            return view('pages.admin.retreat-category.show', [
                'item' => $viewModel,
                'retreatCategory' => $viewModel,
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.retreat-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục khóa tu hoặc danh mục đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.retreat-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin danh mục khóa tu.',
                ]);
        }
    }

    /**
     * Backward-compatible alias for detail.
     */
    public function show(int $id): View|RedirectResponse
    {
        return $this->detail($id);
    }

    /**
     * Update the specified retreat category in storage with optimistic locking (PUT).
     */
    public function update(RetreatCategoryRequest $request, int $id): RedirectResponse
    {
        try {
            $data = $request->validated();
            $result = $this->updateUseCase->execute($id, $data);

            if (! $result->isDirty) {
                return redirect()
                    ->route('admin.retreat-category.detail', $id)
                    ->with('toast', [
                        'type' => 'info',
                        'message' => 'Không có dữ liệu nào thay đổi.',
                    ]);
            }

            return redirect()
                ->route('admin.retreat-category.detail', $id)
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Cập nhật danh mục khóa tu thành công.',
                ]);
        } catch (ConcurrencyException $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.',
                ]);
        } catch (BusinessException|\InvalidArgumentException $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => $e->getMessage(),
                ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.retreat-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục khóa tu hoặc danh mục đã bị xóa.',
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
     * Display confirmation screen before deleting the retreat category.
     */
    public function confirmDelete(int $id): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);
            $viewModel = RetreatCategoryViewModel::fromEntity($entity);

            $retreats = TempleRetreat::query()
                ->where('retreat_category_id', $entity->getId())
                ->get(['retreat_name', 'id']);

            return view('pages.admin.retreat-category.delete', [
                'item' => $viewModel,
                'retreatCategory' => $viewModel,
                'category' => $viewModel,
                'retreats' => $retreats,
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.retreat-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục khóa tu.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.retreat-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin xóa danh mục.',
                ]);
        }
    }

    /**
     * Soft delete the specified retreat category and cascade soft delete child retreats (DELETE).
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($id);

            return redirect()
                ->route('admin.retreat-category.index')
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Xóa danh mục khóa tu thành công.',
                ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.retreat-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục khóa tu hoặc danh mục đã bị xóa.',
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
