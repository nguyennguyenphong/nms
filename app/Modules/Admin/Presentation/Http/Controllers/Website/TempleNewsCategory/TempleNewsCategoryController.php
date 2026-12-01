<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNewsCategory;

use App\Http\Controllers\Controller;
use App\Models\TempleNews;
use App\Modules\Admin\Application\Services\TempleNewsCategory\TempleNewsCategoryDataTableService;
use App\Modules\Admin\Application\Services\TempleNewsCategory\TempleNewsCategoryService;
use App\Modules\Admin\Application\UseCases\TempleNewsCategory\CreateTempleNewsCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleNewsCategory\DeleteTempleNewsCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleNewsCategory\GetActiveTempleNewsCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleNewsCategory\GetAllTempleNewsCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleNewsCategory\GetHiddenTempleNewsCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleNewsCategory\GetTempleNewsCategoryDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleNewsCategory\GetTotalTempleNewsCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleNewsCategory\UpdateTempleNewsCategoryUseCase;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleNewsCategory\TempleNewsCategoryRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleNewsCategory\TempleNewsCategoryViewModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller handling administration actions for Temple News Categories.
 */
class TempleNewsCategoryController extends Controller
{
    public function __construct(
        private readonly CreateTempleNewsCategoryUseCase $createTempleNewsCategoryUseCase,
        private readonly GetAllTempleNewsCategoryUseCase $getAllTempleNewsCategoryUseCase,
        private readonly GetTempleNewsCategoryDetailUseCase $getTempleNewsCategoryDetailUseCase,
        private readonly UpdateTempleNewsCategoryUseCase $updateTempleNewsCategoryUseCase,
        private readonly DeleteTempleNewsCategoryUseCase $deleteTempleNewsCategoryUseCase,
        private readonly GetActiveTempleNewsCategoryUseCase $getActiveTempleNewsCategoryUseCase,
        private readonly GetHiddenTempleNewsCategoryUseCase $getHiddenTempleNewsCategoryUseCase,
        private readonly GetTotalTempleNewsCategoryUseCase $getTotalTempleNewsCategoryUseCase,
        private readonly TempleNewsCategoryService $service,
        private readonly TempleNewsCategoryDataTableService $dataTableService,
    ) {}

    /**
     * Display a paginated listing of temple news categories.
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

        $paginator = $this->getAllTempleNewsCategoryUseCase->execute($filters);
        $paginator->through(fn ($entity) => TempleNewsCategoryViewModel::fromEntity($entity));

        $totalCategories = $this->service->getTotalCategories();
        $totalActive = $this->service->getActiveTempleNewsCategory();
        $totalHidden = $this->service->getHiddenTempleNewsCategory();
        $totalDeletedData = $this->service->getTotalDeletedData();
        $currentTime = current_datetime();

        return view('pages.admin.temple-news-category.index', [
            'items' => $paginator,
            'categories' => $paginator,
            'templeNewsCategories' => $paginator,
            'totalCategories' => $totalCategories,
            'totalActive' => $totalActive,
            'totalDeletedData' => $totalDeletedData,
            'totalHidden' => $totalHidden,
            'totalHiddenData' => $totalHidden,
            'currentTime' => $currentTime,
        ]);
    }

    /**
     * Show the form for creating a new temple news category.
     */
    public function create(): View
    {
        return view('pages.admin.temple-news-category.create');
    }

    /**
     * Store a newly created temple news category in storage.
     */
    public function store(TempleNewsCategoryRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $entity = $this->createTempleNewsCategoryUseCase->execute($data);

            return redirect()
                ->route('admin.temple-news-category.detail', $entity->getCode())
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Tạo mới danh mục tin tức thành công.',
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
     * Display the specified temple news category detail/edit view (GET).
     */
    public function detail(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getTempleNewsCategoryDetailUseCase->execute($code);
            $viewModel = TempleNewsCategoryViewModel::fromEntity($entity);

            return view('pages.admin.temple-news-category.show', [
                'item' => $viewModel,
                'category' => $viewModel,
                'templeNewsCategory' => $viewModel,
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-news-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục tin tức hoặc danh mục đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.temple-news-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin danh mục tin tức.',
                ]);
        }
    }

    /**
     * Update the specified temple news category in storage with optimistic locking (PUT).
     */
    public function update(TempleNewsCategoryRequest $request, string $code): RedirectResponse
    {
        try {
            $data = $request->validated();
            $result = $this->updateTempleNewsCategoryUseCase->execute($code, $data);

            if (! $result->isDirty) {
                return redirect()
                    ->route('admin.temple-news-category.detail', $code)
                    ->with('toast', [
                        'type' => 'info',
                        'message' => 'Không có dữ liệu nào thay đổi.',
                    ]);
            }

            return redirect()
                ->route('admin.temple-news-category.detail', $code)
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Cập nhật danh mục tin tức thành công.',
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
                ->route('admin.temple-news-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục tin tức hoặc danh mục đã bị xóa.',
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
     * Display confirmation screen before deleting the news category.
     */
    public function confirmDelete(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getTempleNewsCategoryDetailUseCase->execute($code);
            $viewModel = TempleNewsCategoryViewModel::fromEntity($entity);

            $news = TempleNews::query()
                ->where('category_id', $entity->getId())
                ->get(['title', 'code']);

            return view('pages.admin.temple-news-category.delete', [
                'item' => $viewModel,
                'category' => $viewModel,
                'news' => $news,
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-news-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục tin tức.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.temple-news-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin xóa danh mục.',
                ]);
        }
    }

    /**
     * Soft delete the specified news category (DELETE).
     */
    public function destroy(string $code): RedirectResponse
    {
        try {
            $this->deleteTempleNewsCategoryUseCase->execute($code);

            return redirect()
                ->route('admin.temple-news-category.index')
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Xóa danh mục tin tức thành công.',
                ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-news-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục tin tức hoặc danh mục đã bị xóa.',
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
