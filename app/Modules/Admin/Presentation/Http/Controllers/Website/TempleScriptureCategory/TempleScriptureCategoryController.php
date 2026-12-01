<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleScriptureCategory;

use App\Modules\Admin\Application\UseCases\TempleScriptureCategory\CreateTempleScriptureCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleScriptureCategory\DeleteTempleScriptureCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleScriptureCategory\GetAllTempleScriptureCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleScriptureCategory\GetTempleScriptureCategoryDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleScriptureCategory\UpdateTempleScriptureCategoryUseCase;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleScriptureCategory\TempleScriptureCategoryRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleScriptureCategory\TempleScriptureCategoryViewModel;
use App\Modules\Admin\Application\Services\TempleScriptureCategory\TempleScriptureCategoryDataTableService;
use App\Modules\Admin\Application\Services\TempleScriptureCategory\TempleScriptureCategoryService;
use App\Http\Controllers\Controller;
use App\Models\TempleScripture;
use App\Models\TempleScriptureCategory as TempleScriptureCategoryModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Controller handling administration actions for Temple Scripture Categories.
 */
class TempleScriptureCategoryController extends Controller
{
    public function __construct(
        private readonly CreateTempleScriptureCategoryUseCase $createUseCase,
        private readonly GetAllTempleScriptureCategoryUseCase $getAllUseCase,
        private readonly GetTempleScriptureCategoryDetailUseCase $getDetailUseCase,
        private readonly UpdateTempleScriptureCategoryUseCase $updateUseCase,
        private readonly DeleteTempleScriptureCategoryUseCase $deleteUseCase,
        private readonly TempleScriptureCategoryService $service,
        private readonly TempleScriptureCategoryDataTableService $dataTableService,
    ) {}

    /**
     * Display a paginated listing of temple scripture categories.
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

        $paginator = $this->getAllUseCase->execute($filters);
        $paginator->through(fn ($entity) => TempleScriptureCategoryViewModel::fromEntity($entity));

        $totalCategories = $this->service->getTotalCategories();
        $totalActive = $this->service->getActiveTempleScriptureCategory();
        $totalHidden = $this->service->getHiddenTempleScriptureCategory();
        $totalDeletedData = $this->service->getTotalDeletedData();
        $currentTime = current_datetime();

        return view('pages.admin.temple-scripture-category.index', [
            'items' => $paginator,
            'categories' => $paginator,
            'templeScriptureCategories' => $paginator,
            'totalCategories' => $totalCategories,
            'totalActive' => $totalActive,
            'totalHidden' => $totalHidden,
            'totalHiddenData' => $totalHidden,
            'totalDeletedData' => $totalDeletedData,
            'currentTime' => $currentTime,
        ]);
    }

    /**
     * Show the form for creating a new temple scripture category.
     */
    public function create(): View
    {
        $parentCategories = TempleScriptureCategoryModel::query()
            ->orderBy('display_order', 'asc')
            ->get();

        return view('pages.admin.temple-scripture-category.create', [
            'parentCategories' => $parentCategories,
        ]);
    }

    /**
     * Store a newly created temple scripture category in storage.
     */
    public function store(TempleScriptureCategoryRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $entity = $this->createUseCase->execute($data);

            return redirect()
                ->route('admin.temple-scripture-category.detail', $entity->getCode())
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Tạo mới danh mục kinh sách thành công.',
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
     * Display the specified temple scripture category detail/edit view (GET).
     */
    public function detail(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $viewModel = TempleScriptureCategoryViewModel::fromEntity($entity);

            $childIds = TempleScriptureCategoryModel::query()
                ->where('parent_id', $entity->getId())
                ->pluck('id')
                ->all();

            $parentCategories = TempleScriptureCategoryModel::query()
                ->where('id', '!=', $entity->getId())
                ->whereNotIn('id', $childIds)
                ->orderBy('display_order', 'asc')
                ->get();

            return view('pages.admin.temple-scripture-category.show', [
                'item' => $viewModel,
                'category' => $viewModel,
                'templeScriptureCategory' => $viewModel,
                'parentCategories' => $parentCategories,
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-scripture-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục kinh sách hoặc danh mục đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.temple-scripture-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin danh mục kinh sách.',
                ]);
        }
    }


    /**
     * Update the specified temple scripture category in storage with optimistic locking (PUT).
     */
    public function update(TempleScriptureCategoryRequest $request, string $code): RedirectResponse
    {
        try {
            $data = $request->validated();
            $result = $this->updateUseCase->execute($code, $data);

            if (! $result->isDirty) {
                return redirect()
                    ->route('admin.temple-scripture-category.detail', $code)
                    ->with('toast', [
                        'type' => 'info',
                        'message' => 'Không có dữ liệu nào thay đổi.',
                    ]);
            }

            return redirect()
                ->route('admin.temple-scripture-category.detail', $code)
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Cập nhật danh mục kinh sách thành công.',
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
                ->route('admin.temple-scripture-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục kinh sách hoặc danh mục đã bị xóa.',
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
     * Display confirmation screen before deleting the scripture category.
     */
    public function confirmDelete(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $viewModel = TempleScriptureCategoryViewModel::fromEntity($entity);

            $childCategories = TempleScriptureCategoryModel::query()
                ->where('parent_id', $entity->getId())
                ->get(['scripture_category_name', 'code']);

            $scriptures = TempleScripture::query()
                ->where('category_id', $entity->getId())
                ->get(['title', 'code']);

            return view('pages.admin.temple-scripture-category.delete', [
                'item' => $viewModel,
                'category' => $viewModel,
                'childCategories' => $childCategories,
                'scriptures' => $scriptures,
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-scripture-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục kinh sách.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.temple-scripture-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin xóa danh mục.',
                ]);
        }
    }

    /**
     * Soft delete the specified scripture category (DELETE).
     */
    public function destroy(string $code): RedirectResponse
    {
        try {
            DB::transaction(function () use ($code) {
                $entity = $this->getDetailUseCase->execute($code);

                TempleScriptureCategoryModel::query()
                    ->where('parent_id', $entity->getId())
                    ->update(['parent_id' => null]);

                TempleScripture::query()
                    ->where('category_id', $entity->getId())
                    ->delete();

                $this->deleteUseCase->execute($code);
            });

            return redirect()
                ->route('admin.temple-scripture-category.index')
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Xóa danh mục kinh sách thành công.',
                ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-scripture-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục kinh sách hoặc danh mục đã bị xóa.',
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
