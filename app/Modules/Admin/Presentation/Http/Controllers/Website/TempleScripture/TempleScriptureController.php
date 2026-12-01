<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleScripture;

use App\Modules\Admin\Application\UseCases\TempleScripture\CreateTempleScriptureUseCase;
use App\Modules\Admin\Application\UseCases\TempleScripture\DeleteTempleScriptureUseCase;
use App\Modules\Admin\Application\UseCases\TempleScripture\GetAllTempleScriptureUseCase;
use App\Modules\Admin\Application\UseCases\TempleScripture\GetTempleScriptureDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleScripture\UpdateTempleScriptureUseCase;
use App\Modules\Admin\Application\UseCases\TempleScriptureCategory\GetAllTempleScriptureCategoryUseCase;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleScripture\TempleScriptureRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleScripture\TempleScriptureViewModel;
use App\Modules\Admin\Presentation\ViewModels\TempleScriptureCategory\TempleScriptureCategoryViewModel;
use App\Modules\Admin\Application\Services\TempleScripture\TempleScriptureDataTableService;
use App\Http\Controllers\Controller;
use App\Models\TempleScriptureCategory as TempleScriptureCategoryModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller handling administration actions for Temple Scriptures.
 */
class TempleScriptureController extends Controller
{
    public function __construct(
        protected CreateTempleScriptureUseCase $createUseCase,
        protected GetAllTempleScriptureUseCase $getAllUseCase,
        protected GetTempleScriptureDetailUseCase $getDetailUseCase,
        protected UpdateTempleScriptureUseCase $updateUseCase,
        protected DeleteTempleScriptureUseCase $deleteUseCase,
        protected GetAllTempleScriptureCategoryUseCase $getAllCategoryUseCase,
        protected TempleScriptureDataTableService $dataTableService,
    ) {}

    /**
     * Display a paginated listing of temple scriptures.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json') {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = [
            'search' => $request->query('search'),
            'sort_by' => $request->query('sort_by', 'id'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => (int) $request->query('per_page', 10),
            'page' => (int) $request->query('page', 1),
        ];

        $paginator = $this->getAllUseCase->execute($filters);
        $paginator->through(fn ($entity) => TempleScriptureViewModel::fromEntity($entity));

        $service = $this->getAllUseCase->getService();
        $totalScriptures = $service->getTotalScriptures();
        $totalDeletedData = $service->getTotalDeletedData();
        $totalHiddenData = $service->getTotalHiddenData();
        $totalDownloads = $service->getTotalDownloads();
        $currentTime = current_datetime();

        return view('pages.admin.temple-scripture.index', [
            'templeScriptures' => $paginator,
            'items' => $paginator,
            'scriptures' => $paginator,
            'totalScriptures' => $totalScriptures,
            'totalDeletedData' => $totalDeletedData,
            'totalHiddenData' => $totalHiddenData,
            'totalDownloads' => $totalDownloads,
            'currentTime' => $currentTime,
        ]);
    }

    /**
     * Show the form for creating a new temple scripture.
     */
    public function create(): View
    {
        $categories = TempleScriptureCategoryModel::query()
            ->where('is_active', 1)
            ->orderBy('display_order', 'asc')
            ->get();

        $categoryOptions = $categories->map(fn ($cat) => [
            'label' => $cat->scripture_category_name,
            'value' => $cat->id,
        ])->all();

        return view('pages.admin.temple-scripture.create', [
            'categories' => $categories,
            'templeScriptureCategories' => $categoryOptions,
        ]);
    }

    /**
     * Store a newly created temple scripture in storage.
     */
    public function store(TempleScriptureRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('pdf_url')) {
            $pdfFile = $request->file('pdf_url');
            $data['pdf_file_size'] = $pdfFile->getSize();
            $data['pdf_url'] = $pdfFile->store('temple-scripture/documents/temp', 'public');
        } else {
            $data['pdf_url'] = (isset($data['pdf_url']) && is_string($data['pdf_url']) && ! str_starts_with($data['pdf_url'], '{') && ! str_starts_with($data['pdf_url'], 'data:')) ? $data['pdf_url'] : null;
        }

        if ($request->hasFile('epub_url')) {
            $data['epub_url'] = $request->file('epub_url')->store('temple-scripture/documents/temp', 'public');
        } else {
            $data['epub_url'] = (isset($data['epub_url']) && is_string($data['epub_url']) && ! str_starts_with($data['epub_url'], '{') && ! str_starts_with($data['epub_url'], 'data:')) ? $data['epub_url'] : null;
        }

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('temple-scripture/images/temp', 'public');
        } else {
            $data['cover_image'] = (isset($data['cover_image']) && is_string($data['cover_image']) && ! str_starts_with($data['cover_image'], '{') && ! str_starts_with($data['cover_image'], 'data:')) ? $data['cover_image'] : null;
        }

        try {
            $entity = $this->createUseCase->execute($data);

            return redirect()
                ->route('admin.temple-scripture.detail', $entity->getCode())
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Tạo mới kinh sách thành công.',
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
                    'message' => 'Đã xảy ra lỗi khi tạo kinh sách: '.$e->getMessage(),
                ]);
        }
    }

    /**
     * Display the specified temple scripture detail/edit view (GET).
     */
    public function detail(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $viewModel = TempleScriptureViewModel::fromEntity($entity);

            $categories = TempleScriptureCategoryModel::query()
                ->where('is_active', 1)
                ->orderBy('display_order', 'asc')
                ->get();

            $categoryOptions = $categories->map(fn ($cat) => [
                'label' => $cat->scripture_category_name,
                'value' => $cat->id,
            ])->all();

            return view('pages.admin.temple-scripture.show', [
                'item' => $viewModel,
                'scripture' => $viewModel,
                'templeScripture' => $viewModel,
                'categories' => $categories,
                'templeScriptureCategories' => $categoryOptions,
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-scripture.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy kinh sách hoặc kinh sách đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.temple-scripture.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin kinh sách.',
                ]);
        }
    }


    /**
     * Update the specified temple scripture in storage with optimistic locking (PUT).
     */
    public function update(TempleScriptureRequest $request, string $code): RedirectResponse
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('pdf_url')) {
                $pdfFile = $request->file('pdf_url');
                $data['pdf_file_size'] = $pdfFile->getSize();
                $data['pdf_url'] = $pdfFile->store('temple-scripture/documents/temp', 'public');
            } elseif ($request->input('remove_pdf_url') === '1') {
                $data['pdf_url'] = '';
            } else {
                unset($data['pdf_url']);
            }

            if ($request->hasFile('epub_url')) {
                $data['epub_url'] = $request->file('epub_url')->store('temple-scripture/documents/temp', 'public');
            } elseif ($request->input('remove_epub_url') === '1') {
                $data['epub_url'] = '';
            } else {
                unset($data['epub_url']);
            }

            if ($request->hasFile('cover_image')) {
                $data['cover_image'] = $request->file('cover_image')->store('temple-scripture/images/temp', 'public');
            } elseif ($request->input('remove_cover_image') === '1') {
                $data['cover_image'] = '';
            } else {
                unset($data['cover_image']);
            }

            $result = $this->updateUseCase->execute($code, $data);

            if (! $result->isDirty) {
                return redirect()
                    ->route('admin.temple-scripture.detail', $code)
                    ->with('toast', [
                        'type' => 'info',
                        'message' => 'Không có dữ liệu nào thay đổi.',
                    ]);
            }

            return redirect()
                ->route('admin.temple-scripture.detail', $code)
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Cập nhật kinh sách thành công.',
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
                ->route('admin.temple-scripture.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy kinh sách hoặc kinh sách đã bị xóa.',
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
     * Display confirmation screen before deleting the scripture.
     */
    public function confirmDelete(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $viewModel = TempleScriptureViewModel::fromEntity($entity);

            return view('pages.admin.temple-scripture.delete', [
                'item' => $viewModel,
                'scripture' => $viewModel,
                'templeScripture' => $viewModel,
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-scripture.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy kinh sách hoặc kinh sách đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.temple-scripture.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin xóa kinh sách.',
                ]);
        }
    }

    /**
     * Soft delete the specified scripture (DELETE).
     */
    public function destroy(string $code): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($code);

            return redirect()
                ->route('admin.temple-scripture.index')
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Xóa kinh sách thành công.',
                ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-scripture.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy kinh sách hoặc kinh sách đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Đã xảy ra lỗi khi xóa kinh sách: '.$e->getMessage(),
                ]);
        }
    }
}
