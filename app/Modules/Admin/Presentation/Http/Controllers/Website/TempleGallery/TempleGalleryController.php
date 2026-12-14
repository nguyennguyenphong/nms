<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleGallery;

use App\Modules\Admin\Application\DTOs\TempleGallery\TempleGalleryDTO;
use App\Modules\Admin\Application\Services\TempleGallery\TempleGalleryDataTableService;
use App\Modules\Admin\Application\Services\TempleGallery\TempleGalleryService;
use App\Modules\Admin\Application\UseCases\TempleGallery\CreateTempleGalleryUseCase;
use App\Modules\Admin\Application\UseCases\TempleGallery\DeleteTempleGalleryUseCase;
use App\Modules\Admin\Application\UseCases\TempleGallery\GetAllTempleGalleryUseCase;
use App\Modules\Admin\Application\UseCases\TempleGallery\GetTempleGalleryDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleGallery\GetTotalDeletedGalleryUseCase;
use App\Modules\Admin\Application\UseCases\TempleGallery\GetTotalDraftGalleryUseCase;
use App\Modules\Admin\Application\UseCases\TempleGallery\GetTotalFeaturedGalleryUseCase;
use App\Modules\Admin\Application\UseCases\TempleGallery\GetTotalGalleryUseCase;
use App\Modules\Admin\Application\UseCases\TempleGallery\GetTotalPublishedGalleryUseCase;
use App\Modules\Admin\Application\UseCases\TempleGallery\UpdateTempleGalleryUseCase;
use App\Modules\Admin\Application\UseCases\TempleGalleryCategory\GetAllTempleGalleryCategoryUseCase;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleGallery\TempleGalleryRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleGallery\TempleGalleryViewModel;
use App\Modules\Admin\Presentation\ViewModels\TempleGalleryCategory\TempleGalleryCategoryViewModel;
use App\Modules\Common\Infrastructure\Support\MediaStorage;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TempleGalleryController extends Controller
{
    public function __construct(
        private readonly CreateTempleGalleryUseCase $createTempleGalleryUseCase,
        private readonly GetAllTempleGalleryUseCase $getAllTempleGalleryUseCase,
        private readonly GetTempleGalleryDetailUseCase $getTempleGalleryDetailUseCase,
        private readonly UpdateTempleGalleryUseCase $updateTempleGalleryUseCase,
        private readonly DeleteTempleGalleryUseCase $deleteTempleGalleryUseCase,
        private readonly GetTotalGalleryUseCase $getTotalGalleryUseCase,
        private readonly GetTotalPublishedGalleryUseCase $getTotalPublishedGalleryUseCase,
        private readonly GetTotalDraftGalleryUseCase $getTotalDraftGalleryUseCase,
        private readonly GetTotalFeaturedGalleryUseCase $getTotalFeaturedGalleryUseCase,
        private readonly GetTotalDeletedGalleryUseCase $getTotalDeletedGalleryUseCase,
        private readonly GetAllTempleGalleryCategoryUseCase $getAllCategoryUseCase,
        private readonly TempleGalleryDataTableService $dataTableService,
        private readonly TempleGalleryService $service,
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json') {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = [
            'search' => $request->query('search'),
            'category_id' => $request->query('category_id'),
            'status' => $request->query('status'),
            'sort_by' => $request->query('sort_by', 'id'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => $request->query('per_page', 10),
        ];

        $paginator = $this->getAllTempleGalleryUseCase->execute($filters);

        $galleries = $paginator->through(
            fn ($entity) => TempleGalleryViewModel::fromEntity($entity)
        );

        $currentTime = currentDatetime();

        $totalGalleries = $this->getTotalGalleryUseCase->execute();
        $totalPublished = $this->getTotalPublishedGalleryUseCase->execute();
        $totalDraft = $this->getTotalDraftGalleryUseCase->execute();
        $totalFeatured = $this->getTotalFeaturedGalleryUseCase->execute();
        $totalDeleted = $this->getTotalDeletedGalleryUseCase->execute();

        $categories = $this->getAllCategoryUseCase->getAll();
        $categoriesViewModels = array_map(
            fn ($entity) => TempleGalleryCategoryViewModel::fromEntity($entity),
            $categories
        );

        return view('pages.admin.temple-gallery.index', [
            'items' => $galleries,
            'galleries' => $galleries,
            'currentTime' => $currentTime,
            'totalGalleries' => $totalGalleries,
            'totalPublished' => $totalPublished,
            'totalDraft' => $totalDraft,
            'totalFeatured' => $totalFeatured,
            'totalDeleted' => $totalDeleted,
            'categories' => $categoriesViewModels,
        ]);
    }

    public function create(): View
    {
        $categories = $this->getAllCategoryUseCase->getAll();
        $categoriesViewModels = array_map(
            fn ($entity) => TempleGalleryCategoryViewModel::fromEntity($entity),
            $categories
        );

        return view('pages.admin.temple-gallery.create', [
            'categories' => $categoriesViewModels,
        ]);
    }

    public function detail(int $id): View|RedirectResponse
    {
        try {
            $entity = $this->getTempleGalleryDetailUseCase->execute($id);
            $gallery = TempleGalleryViewModel::fromEntity($entity);

            $categories = $this->getAllCategoryUseCase->getAll();
            $categoriesViewModels = array_map(
                fn ($category) => TempleGalleryCategoryViewModel::fromEntity($category),
                $categories
            );

            return view('pages.admin.temple-gallery.show', [
                'item' => $gallery,
                'gallery' => $gallery,
                'categories' => $categoriesViewModels,
            ]);
        } catch (NotFoundException $exception) {
            return redirect()
                ->route('admin.temple-gallery.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy bộ sưu tập hoặc bộ sưu tập đã bị xóa.',
                ]);
        } catch (\Throwable $exception) {
            return redirect()
                ->route('admin.temple-gallery.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin bộ sưu tập.',
                ]);
        }
    }

    public function show(int $id): View|RedirectResponse
    {
        return $this->detail($id);
    }

    public function store(TempleGalleryRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            $path = MediaStorage::store($request->file('thumbnail'), 'temple-gallery/thumbnail');
            $data['thumbnail'] = 'storage/'.$path;
        } elseif (! isset($data['thumbnail']) || ! is_string($data['thumbnail']) || str_starts_with($data['thumbnail'], '{')) {
            unset($data['thumbnail']);
        }

        if ($request->hasFile('banner')) {
            $path = MediaStorage::store($request->file('banner'), 'temple-gallery/banner');
            $data['banner'] = 'storage/'.$path;
        } elseif (! isset($data['banner']) || ! is_string($data['banner']) || str_starts_with($data['banner'], '{')) {
            unset($data['banner']);
        }

        $data['photos'] = $request->file('photos', []);
        $data['videos'] = $request->file('videos', []);

        try {
            $userId = Auth::guard('admin')->id() ?? Auth::id();
            $dto = TempleGalleryDTO::forCreate($data, $userId ? (int) $userId : null);
            $entity = $this->createTempleGalleryUseCase->execute($dto);

            return redirect()
                ->route('admin.temple-gallery.detail', $entity->getId())
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Tạo bộ sưu tập thành công.',
                ]);
        } catch (BusinessException $exception) {
            return back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => $exception->getMessage(),
                ]);
        } catch (\Throwable $exception) {
            return back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Đã xảy ra lỗi khi tạo bộ sưu tập: '.$exception->getMessage(),
                ]);
        }
    }

    public function update(TempleGalleryRequest $request, int $id): RedirectResponse
    {
        $data = $request->validated();

        $existing = null;
        try {
            $existing = $this->getTempleGalleryDetailUseCase->execute($id);
        } catch (\Throwable $exception) {
            // Handled downstream by updateUseCase if not found
        }

        // Handle thumbnail comparison
        if ($request->hasFile('thumbnail')) {
            $uploadedThumb = $request->file('thumbnail');
            $existingThumb = $existing?->getThumbnail();
            $isSameImage = false;

            if (! empty($existingThumb)) {
                $cleanPath = ltrim(str_replace('storage/', '', $existingThumb), '/');
                $diskPath = Storage::disk('public')->path($cleanPath);
                if (file_exists($diskPath) && md5_file($uploadedThumb->getRealPath()) === md5_file($diskPath)) {
                    $isSameImage = true;
                }
            }

            if ($isSameImage) {
                $data['thumbnail'] = $existingThumb;
            } else {
                $path = MediaStorage::store($uploadedThumb, 'temple-gallery/thumbnail');
                $data['thumbnail'] = 'storage/'.$path;
            }
        } elseif ($data['remove_thumbnail'] ?? false) {
            $data['thumbnail'] = null;
        } else {
            if ($existing?->getThumbnail()) {
                $data['thumbnail'] = $existing->getThumbnail();
            } else {
                unset($data['thumbnail']);
            }
        }

        // Handle banner comparison
        if ($request->hasFile('banner')) {
            $uploadedBanner = $request->file('banner');
            $existingBanner = $existing?->getBanner();
            $isSameBanner = false;

            if (! empty($existingBanner)) {
                $cleanPath = ltrim(str_replace('storage/', '', $existingBanner), '/');
                $diskPath = Storage::disk('public')->path($cleanPath);
                if (file_exists($diskPath) && md5_file($uploadedBanner->getRealPath()) === md5_file($diskPath)) {
                    $isSameBanner = true;
                }
            }

            if ($isSameBanner) {
                $data['banner'] = $existingBanner;
            } else {
                $path = MediaStorage::store($uploadedBanner, 'temple-gallery/banner');
                $data['banner'] = 'storage/'.$path;
            }
        } elseif ($data['remove_banner'] ?? false) {
            $data['banner'] = null;
        } else {
            if ($existing?->getBanner()) {
                $data['banner'] = $existing->getBanner();
            } else {
                unset($data['banner']);
            }
        }

        $data['photos'] = $request->file('photos', []);
        $data['videos'] = $request->file('videos', []);
        $data['removed_item_ids'] = $request->input('removed_item_ids', []);

        try {
            $userId = Auth::guard('admin')->id() ?? Auth::id();
            $dto = TempleGalleryDTO::forUpdate($id, $data, $userId ? (int) $userId : null);
            $result = $this->updateTempleGalleryUseCase->execute($id, $dto);

            $response = ! $result->isDirty
                ? redirect()
                    ->route('admin.temple-gallery.detail', $id)
                    ->with('toast', [
                        'type' => 'info',
                        'message' => 'Không có dữ liệu nào thay đổi.',
                    ])
                : redirect()
                    ->route('admin.temple-gallery.detail', $id)
                    ->with('toast', [
                        'type' => 'success',
                        'message' => 'Cập nhật bộ sưu tập thành công.',
                    ]);
        } catch (ConcurrencyException $exception) {
            $response = back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.',
                ]);
        } catch (BusinessException $exception) {
            $response = back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => $exception->getMessage(),
                ]);
        } catch (NotFoundException $exception) {
            $response = redirect()
                ->route('admin.temple-gallery.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy bộ sưu tập hoặc bộ sưu tập đã bị xóa.',
                ]);
        } catch (\Throwable $exception) {
            $response = back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Đã xảy ra lỗi khi cập nhật bộ sưu tập: '.$exception->getMessage(),
                ]);
        }

        return $response;
    }

    public function confirmDelete(int $id): View|RedirectResponse
    {
        try {
            $entity = $this->getTempleGalleryDetailUseCase->execute($id);
            $gallery = TempleGalleryViewModel::fromEntity($entity);
            $itemsCount = $this->service->getItemsCount($entity->getId());

            return view('pages.admin.temple-gallery.delete', [
                'item' => $gallery,
                'gallery' => $gallery,
                'templeGallery' => $gallery,
                'itemsCount' => $itemsCount,
            ]);
        } catch (NotFoundException $exception) {
            return redirect()
                ->route('admin.temple-gallery.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy bộ sưu tập.',
                ]);
        } catch (\Throwable $exception) {
            return redirect()
                ->route('admin.temple-gallery.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin xóa bộ sưu tập.',
                ]);
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteTempleGalleryUseCase->execute($id);

            return redirect()
                ->route('admin.temple-gallery.index')
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Xóa bộ sưu tập thành công.',
                ]);
        } catch (NotFoundException $exception) {
            return redirect()
                ->route('admin.temple-gallery.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy bộ sưu tập hoặc bộ sưu tập đã bị xóa.',
                ]);
        } catch (\Throwable $exception) {
            return back()->with('toast', [
                'type' => 'danger',
                'message' => 'Đã xảy ra lỗi khi xóa bộ sưu tập: '.$exception->getMessage(),
            ]);
        }
    }
}
