<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleGalleryCategory;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\Services\TempleGalleryCategory\TempleGalleryCategoryDataTableService;
use App\Modules\Admin\Application\Services\TempleGalleryCategory\TempleGalleryCategoryService;
use App\Modules\Admin\Application\UseCases\TempleGalleryCategory\CreateTempleGalleryCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleGalleryCategory\DeleteTempleGalleryCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleGalleryCategory\GetActiveTempleGalleryCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleGalleryCategory\GetAllTempleGalleryCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleGalleryCategory\GetTempleGalleryCategoryDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleGalleryCategory\GetTotalActiveTempleGalleryCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleGalleryCategory\GetTotalHiddenTempleGalleryCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleGalleryCategory\GetTotalRootTempleGalleryCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleGalleryCategory\GetTotalTempleGalleryCategoryUseCase;
use App\Modules\Admin\Application\UseCases\TempleGalleryCategory\UpdateTempleGalleryCategoryUseCase;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleGalleryCategory\TempleGalleryCategoryRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleGalleryCategory\TempleGalleryCategoryViewModel;
use App\Support\MediaStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TempleGalleryCategoryController extends Controller
{
    public function __construct(
        private readonly CreateTempleGalleryCategoryUseCase $createUseCase,
        private readonly GetAllTempleGalleryCategoryUseCase $getAllUseCase,
        private readonly GetTempleGalleryCategoryDetailUseCase $getDetailUseCase,
        private readonly UpdateTempleGalleryCategoryUseCase $updateUseCase,
        private readonly DeleteTempleGalleryCategoryUseCase $deleteUseCase,
        private readonly GetActiveTempleGalleryCategoryUseCase $getActiveUseCase,
        private readonly GetTotalTempleGalleryCategoryUseCase $getTotalUseCase,
        private readonly GetTotalActiveTempleGalleryCategoryUseCase $getTotalActiveUseCase,
        private readonly GetTotalHiddenTempleGalleryCategoryUseCase $getTotalHiddenUseCase,
        private readonly GetTotalRootTempleGalleryCategoryUseCase $getTotalRootUseCase,
        private readonly TempleGalleryCategoryService $service,
        private readonly TempleGalleryCategoryDataTableService $dataTableService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json') {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = [
            'search' => $request->query('search'),
            'is_active' => $request->query('is_active'),
            'parent_id' => $request->query('parent_id'),
            'per_page' => $request->query('per_page', 10),
            'sortBy' => $request->query('sortBy', 'display_order'),
            'sortDirection' => $request->query('sortDirection', 'asc'),
        ];

        $paginator = $this->service->getPaginated($filters);
        $categories = $paginator->through(
            fn ($entity) => TempleGalleryCategoryViewModel::fromEntity($entity)
        );

        $statistics = [
            'total' => $this->getTotalUseCase->execute(),
            'active' => $this->getTotalActiveUseCase->execute(),
            'hidden' => $this->getTotalHiddenUseCase->execute(),
            'root' => $this->getTotalRootUseCase->execute(),
            'deleted' => $this->service->getTotalDeletedData(),
        ];

        $currentTime = current_datetime();
        $totalCategories = $statistics['total'];
        $totalActive = $statistics['active'];
        $totalHidden = $statistics['hidden'];
        $totalDeleted = $statistics['deleted'];

        // Fetch parent categories for filter via service (max depth 2 can be parents)
        $parentEntities = $this->service->getAvailableParents();
        $parentCategories = array_map(
            fn ($cat) => TempleGalleryCategoryViewModel::fromEntity($cat),
            $parentEntities
        );

        return view('pages.admin.temple-gallery-category.index', [
            'categories' => $categories,
            'items' => $categories,
            'statistics' => $statistics,
            'totalCategories' => $totalCategories,
            'totalActive' => $totalActive,
            'totalHidden' => $totalHidden,
            'totalDeleted' => $totalDeleted,
            'currentTime' => $currentTime,
            'parentCategories' => $parentCategories,
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        $parentEntities = $this->service->getAvailableParents();
        $parentCategories = array_map(
            fn ($cat) => TempleGalleryCategoryViewModel::fromEntity($cat),
            $parentEntities
        );

        return view('pages.admin.temple-gallery-category.create', [
            'parentCategories' => $parentCategories,
        ]);
    }

    public function store(TempleGalleryCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            $path = MediaStorage::store($request->file('cover_image'), 'temple-gallery-category/cover-image');
            $data['cover_image'] = 'storage/'.$path;
        }

        try {
            $userId = Auth::guard('admin')->id() ?? Auth::id();
            $entity = $this->createUseCase->execute($data, $userId ? (int) $userId : null);

            return redirect()
                ->route('admin.temple-gallery-category.detail', $entity->getCode())
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Tạo danh mục bộ sưu tập thành công.',
                ]);
        } catch (BusinessException $e) {
            return redirect()->back()->withInput()->with('toast', [
                'type' => 'error',
                'message' => $e->getMessage(),
            ]);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('toast', [
                'type' => 'error',
                'message' => 'Lỗi hệ thống khi tạo danh mục: '.$e->getMessage(),
            ]);
        }
    }

    public function detail(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $viewModel = TempleGalleryCategoryViewModel::fromEntity($entity);

            // Potential parents exclude self and descendants
            $parentEntities = $this->service->getAvailableParents($entity->getId());
            $parentCategories = array_map(
                fn ($cat) => TempleGalleryCategoryViewModel::fromEntity($cat),
                $parentEntities
            );

            $associatedGalleries = $this->service->getAssociatedGalleries($entity->getId());
            $galleriesCount = count($associatedGalleries);

            return view('pages.admin.temple-gallery-category.show', [
                'category' => $viewModel,
                'templeGalleryCategory' => $viewModel,
                'item' => $viewModel,
                'parentCategories' => $parentCategories,
                'galleriesCount' => $galleriesCount,
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.temple-gallery-category.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy danh mục bộ sưu tập yêu cầu.',
            ]);
        }
    }

    public function update(string $code, TempleGalleryCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();

        try {
            $existing = $this->getDetailUseCase->execute($code);

            if ($request->hasFile('cover_image')) {
                $uploadedCover = $request->file('cover_image');
                $existingCover = $existing->getCoverImage();
                $isSame = false;

                if (! empty($existingCover)) {
                    $cleanPath = ltrim(str_replace('storage/', '', $existingCover), '/');
                    $diskPath = Storage::disk('public')->path($cleanPath);
                    if (file_exists($diskPath) && md5_file($uploadedCover->getRealPath()) === md5_file($diskPath)) {
                        $isSame = true;
                    }
                }

                if ($isSame) {
                    $data['cover_image'] = $existingCover;
                } else {
                    $path = MediaStorage::store($uploadedCover, 'temple-gallery-category/cover-image');
                    $data['cover_image'] = 'storage/'.$path;
                }
            } elseif (! empty($data['remove_cover_image'])) {
                $data['cover_image'] = null;
            } else {
                $data['cover_image'] = $existing->getCoverImage();
            }

            $userId = Auth::guard('admin')->id() ?? Auth::id();
            $result = $this->updateUseCase->execute($code, $data, $userId ? (int) $userId : null);

            if (! $result->isDirty) {
                return redirect()
                    ->route('admin.temple-gallery-category.detail', $code)
                    ->with('toast', [
                        'type' => 'info',
                        'message' => 'Không có dữ liệu nào thay đổi.',
                    ]);
            }

            return redirect()
                ->route('admin.temple-gallery-category.detail', $code)
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Cập nhật danh mục bộ sưu tập thành công.',
                ]);
        } catch (ConcurrencyException $e) {
            return redirect()->route('admin.temple-gallery-category.detail', $code)->with('toast', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        } catch (BusinessException $e) {
            return redirect()->back()->withInput()->with('toast', [
                'type' => 'error',
                'message' => $e->getMessage(),
            ]);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('toast', [
                'type' => 'error',
                'message' => 'Lỗi khi cập nhật danh mục: '.$e->getMessage(),
            ]);
        }
    }

    public function confirmDelete(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $viewModel = TempleGalleryCategoryViewModel::fromEntity($entity);

            $associatedGalleries = $this->service->getAssociatedGalleries($entity->getId());
            $childEntities = $this->service->getChildCategories($entity->getId());
            $childCategories = array_map(
                fn ($child) => TempleGalleryCategoryViewModel::fromEntity($child),
                $childEntities
            );

            return view('pages.admin.temple-gallery-category.delete', [
                'category' => $viewModel,
                'item' => $viewModel,
                'galleries' => $associatedGalleries,
                'children' => $childCategories,
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.temple-gallery-category.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy danh mục cần xóa.',
            ]);
        }
    }

    public function destroy(string $code): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($code);

            return redirect()->route('admin.temple-gallery-category.index')->with('toast', [
                'type' => 'success',
                'message' => 'Xóa danh mục bộ sưu tập thành công.',
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.temple-gallery-category.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy danh mục cần xóa.',
            ]);
        } catch (\Throwable $e) {
            return redirect()->route('admin.temple-gallery-category.index')->with('toast', [
                'type' => 'error',
                'message' => 'Lỗi khi xóa danh mục: '.$e->getMessage(),
            ]);
        }
    }
}
