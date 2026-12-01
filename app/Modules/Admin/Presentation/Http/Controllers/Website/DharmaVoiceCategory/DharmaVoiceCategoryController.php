<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\DharmaVoiceCategory;

use App\Http\Controllers\Controller;
use App\Models\DharmaVoice;
use App\Modules\Admin\Application\Services\DharmaVoiceCategory\DharmaVoiceCategoryDataTableService;
use App\Modules\Admin\Application\Services\DharmaVoiceCategory\DharmaVoiceCategoryService;
use App\Modules\Admin\Application\UseCases\DharmaVoiceCategory\CreateDharmaVoiceCategoryUseCase;
use App\Modules\Admin\Application\UseCases\DharmaVoiceCategory\DeleteDharmaVoiceCategoryUseCase;
use App\Modules\Admin\Application\UseCases\DharmaVoiceCategory\GetAllDharmaVoiceCategoryUseCase;
use App\Modules\Admin\Application\UseCases\DharmaVoiceCategory\GetDharmaVoiceCategoryDetailUseCase;
use App\Modules\Admin\Application\UseCases\DharmaVoiceCategory\UpdateDharmaVoiceCategoryUseCase;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\DharmaVoiceCategory\DharmaVoiceCategoryRequest;
use App\Modules\Admin\Presentation\ViewModels\DharmaVoiceCategory\DharmaVoiceCategoryViewModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller handling administration actions for Dharma Voice Categories.
 */
class DharmaVoiceCategoryController extends Controller
{
    public function __construct(
        private readonly CreateDharmaVoiceCategoryUseCase $createUseCase,
        private readonly GetAllDharmaVoiceCategoryUseCase $getAllUseCase,
        private readonly GetDharmaVoiceCategoryDetailUseCase $getDetailUseCase,
        private readonly UpdateDharmaVoiceCategoryUseCase $updateUseCase,
        private readonly DeleteDharmaVoiceCategoryUseCase $deleteUseCase,
        private readonly DharmaVoiceCategoryService $service,
        private readonly DharmaVoiceCategoryDataTableService $dataTableService,
    ) {}

    /**
     * Display a paginated listing of dharma voice categories.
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
        $paginator->through(fn ($entity) => DharmaVoiceCategoryViewModel::fromEntity($entity));

        $totalCategories = $this->service->getTotalCategories();
        $totalActive = $this->service->getTotalActiveCategories();
        $totalDeletedCategories = $this->service->getTotalDeletedCategories();
        $totalHiddenCategories = $this->service->getTotalHiddenCategories();
        $currentTime = current_datetime();

        return view('pages.admin.dharma-voice-category.index', [
            'items' => $paginator,
            'categories' => $paginator,
            'dharmaVoiceCategories' => $paginator,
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
     * Show the form for creating a new dharma voice category.
     */
    public function create(): View
    {
        return view('pages.admin.dharma-voice-category.create');
    }

    /**
     * Store a newly created dharma voice category in storage.
     */
    public function store(DharmaVoiceCategoryRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $entity = $this->createUseCase->execute($data);

            return redirect()
                ->route('admin.dharma-voice-category.detail', $entity->getCode())
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Tạo mới danh mục pháp âm thành công.',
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
                    'message' => 'Đã xảy ra lỗi khi tạo danh mục pháp âm: '.$e->getMessage(),
                ]);
        }
    }

    /**
     * Display the specified dharma voice category detail/edit view (GET).
     */
    public function detail(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $viewModel = DharmaVoiceCategoryViewModel::fromEntity($entity);

            return view('pages.admin.dharma-voice-category.show', [
                'item' => $viewModel,
                'category' => $viewModel,
                'dharmaVoiceCategory' => $viewModel,
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.dharma-voice-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục pháp âm hoặc danh mục đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.dharma-voice-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin danh mục pháp âm.',
                ]);
        }
    }

    /**
     * Backward-compatible alias for detail.
     */
    public function show(string $code): View|RedirectResponse
    {
        return $this->detail($code);
    }

    /**
     * Update the specified dharma voice category in storage with optimistic locking (PUT).
     */
    public function update(DharmaVoiceCategoryRequest $request, string $code): RedirectResponse
    {
        try {
            $data = $request->validated();
            $result = $this->updateUseCase->execute($code, $data);

            if (! $result->isDirty) {
                return redirect()
                    ->route('admin.dharma-voice-category.detail', $code)
                    ->with('toast', [
                        'type' => 'info',
                        'message' => 'Không có dữ liệu nào thay đổi.',
                    ]);
            }

            return redirect()
                ->route('admin.dharma-voice-category.detail', $code)
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Cập nhật danh mục pháp âm thành công.',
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
                ->route('admin.dharma-voice-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục pháp âm hoặc danh mục đã bị xóa.',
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
     * Display confirmation screen before deleting the dharma voice category.
     */
    public function confirmDelete(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $viewModel = DharmaVoiceCategoryViewModel::fromEntity($entity);

            $voices = DharmaVoice::query()
                ->where('category_id', $entity->getId())
                ->get(['title', 'code']);

            return view('pages.admin.dharma-voice-category.delete', [
                'item' => $viewModel,
                'category' => $viewModel,
                'dharmaVoiceCategory' => $viewModel,
                'voices' => $voices,
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.dharma-voice-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục pháp âm.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.dharma-voice-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin xóa danh mục.',
                ]);
        }
    }

    /**
     * Soft delete the specified dharma voice category and cascade child voices (DELETE).
     */
    public function destroy(string $code): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($code);

            return redirect()
                ->route('admin.dharma-voice-category.index')
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Xóa danh mục pháp âm thành công.',
                ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.dharma-voice-category.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục pháp âm hoặc danh mục đã bị xóa.',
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
