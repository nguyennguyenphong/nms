<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNews;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\Services\TempleNews\TempleNewsDataTableService;
use App\Modules\Admin\Application\UseCases\TempleNews\CreateTempleNewsUseCase;
use App\Modules\Admin\Application\UseCases\TempleNews\DeleteTempleNewsUseCase;
use App\Modules\Admin\Application\UseCases\TempleNews\GetAllTempleNewsUseCase;
use App\Modules\Admin\Application\UseCases\TempleNews\GetTempleNewsDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleNews\GetTotalDeletedNewsUseCase;
use App\Modules\Admin\Application\UseCases\TempleNews\GetTotalHiddenNewsUseCase;
use App\Modules\Admin\Application\UseCases\TempleNews\GetTotalNewsUseCase;
use App\Modules\Admin\Application\UseCases\TempleNews\UpdateTempleNewsUseCase;
use App\Modules\Admin\Application\UseCases\TempleNewsCategory\GetAllTempleNewsCategoryUseCase;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleNews\TempleNewsRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleNews\TempleNewsViewModel;
use App\Modules\Admin\Presentation\ViewModels\TempleNewsCategory\TempleNewsCategoryViewModel;
use App\Support\MediaStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TempleNewsController extends Controller
{
    public function __construct(
        private readonly CreateTempleNewsUseCase $createTempleNewsUseCase,
        private readonly GetAllTempleNewsUseCase $getAllTempleNewsUseCase,
        private readonly GetTempleNewsDetailUseCase $getTempleNewsDetailUseCase,
        private readonly UpdateTempleNewsUseCase $updateTempleNewsUseCase,
        private readonly DeleteTempleNewsUseCase $deleteTempleNewsUseCase,
        private readonly GetTotalNewsUseCase $getTotalNewsUseCase,
        private readonly GetTotalDeletedNewsUseCase $getTotalDeletedNewsUseCase,
        private readonly GetTotalHiddenNewsUseCase $getTotalHiddenNewsUseCase,
        private readonly GetAllTempleNewsCategoryUseCase $getAllCategoryUseCase,
        private readonly TempleNewsDataTableService $dataTableService,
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

        $paginator = $this->getAllTempleNewsUseCase->execute($filters);

        $news = $paginator->through(
            fn ($entity) => TempleNewsViewModel::fromEntity($entity)
        );

        $currentTime = current_datetime();

        $totalNews = $this->getTotalNewsUseCase->execute();
        $totalDeletedNews = $this->getTotalDeletedNewsUseCase->execute();
        $totalHiddenNews = $this->getTotalHiddenNewsUseCase->execute();

        $categories = $this->getAllCategoryUseCase->getAll();
        $categoriesViewModels = array_map(
            fn ($entity) => TempleNewsCategoryViewModel::fromEntity($entity),
            $categories
        );

        return view('pages.admin.temple-news.index', [
            'news' => $news,
            'items' => $news,
            'templeNews' => $news,
            'currentTime' => $currentTime,
            'totalNews' => $totalNews,
            'totalDeletedNews' => $totalDeletedNews,
            'totalDeletedData' => $totalDeletedNews,
            'totalHiddenNews' => $totalHiddenNews,
            'totalHiddenData' => $totalHiddenNews,
            'categories' => $categoriesViewModels,
        ]);
    }

    public function create(): View
    {
        $categories = $this->getAllCategoryUseCase->getAll();
        $categoriesViewModels = array_map(
            fn ($entity) => TempleNewsCategoryViewModel::fromEntity($entity),
            $categories
        );

        return view('pages.admin.temple-news.create', [
            'categories' => $categoriesViewModels,
        ]);
    }

    public function detail(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getTempleNewsDetailUseCase->execute($code);
            $news = TempleNewsViewModel::fromEntity($entity);

            $categories = $this->getAllCategoryUseCase->getAll();
            $categoriesViewModels = array_map(
                fn ($cat) => TempleNewsCategoryViewModel::fromEntity($cat),
                $categories
            );

            return view('pages.admin.temple-news.show', [
                'item' => $news,
                'news' => $news,
                'templeNews' => $news,
                'categories' => $categoriesViewModels,
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-news.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy tin tức hoặc tin tức đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.temple-news.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin tin tức.',
                ]);
        }
    }

    public function show(string $code): View|RedirectResponse
    {
        return $this->detail($code);
    }

    public function store(TempleNewsRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            $path = MediaStorage::store($request->file('thumbnail'), 'temple-news/thumbnail');
            $data['thumbnail'] = 'storage/'.$path;
        } elseif (! isset($data['thumbnail']) || ! is_string($data['thumbnail']) || str_starts_with($data['thumbnail'], '{')) {
            unset($data['thumbnail']);
        }

        if ($request->hasFile('banner')) {
            $path = MediaStorage::store($request->file('banner'), 'temple-news/banner');
            $data['banner'] = 'storage/'.$path;
        } elseif (! isset($data['banner']) || ! is_string($data['banner']) || str_starts_with($data['banner'], '{')) {
            unset($data['banner']);
        }

        try {
            $entity = $this->createTempleNewsUseCase->execute($data);

            return redirect()
                ->route('admin.temple-news.detail', $entity->getCode())
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Tạo bài viết tin tức thành công.',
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
                    'message' => 'Đã xảy ra lỗi khi tạo bài viết tin tức: '.$e->getMessage(),
                ]);
        }
    }

    public function update(TempleNewsRequest $request, string $code): RedirectResponse
    {
        $data = $request->validated();

        $existing = null;
        try {
            $existing = $this->getTempleNewsDetailUseCase->execute($code);
        } catch (\Throwable $e) {
            // Handled downstream by updateUseCase if not found
        }

        // Handle thumbnail comparison: if same image, keep original; if different, save new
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
                $path = MediaStorage::store($uploadedThumb, 'temple-news/thumbnail');
                $data['thumbnail'] = 'storage/'.$path;
            }
        } elseif (! empty($data['remove_thumbnail']) && (int) $data['remove_thumbnail'] === 1) {
            $data['thumbnail'] = null;
        } else {
            if ($existing?->getThumbnail()) {
                $data['thumbnail'] = $existing->getThumbnail();
            } else {
                unset($data['thumbnail']);
            }
        }

        // Handle banner comparison: if same image, keep original; if different, save new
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
                $path = MediaStorage::store($uploadedBanner, 'temple-news/banner');
                $data['banner'] = 'storage/'.$path;
            }
        } elseif (! empty($data['remove_banner']) && (int) $data['remove_banner'] === 1) {
            $data['banner'] = null;
        } else {
            if ($existing?->getBanner()) {
                $data['banner'] = $existing->getBanner();
            } else {
                unset($data['banner']);
            }
        }

        try {
            $result = $this->updateTempleNewsUseCase->execute($code, $data);

            if (! $result->isDirty) {
                return redirect()
                    ->route('admin.temple-news.detail', $code)
                    ->with('toast', [
                        'type' => 'info',
                        'message' => 'Không có dữ liệu nào thay đổi.',
                    ]);
            }

            return redirect()
                ->route('admin.temple-news.detail', $code)
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Cập nhật bài viết tin tức thành công.',
                ]);
        } catch (ConcurrencyException $e) {
            return back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.',
                ]);
        } catch (BusinessException $e) {
            return back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => $e->getMessage(),
                ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-news.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy tin tức hoặc tin tức đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Đã xảy ra lỗi khi cập nhật bài viết tin tức: '.$e->getMessage(),
                ]);
        }
    }

    public function confirmDelete(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getTempleNewsDetailUseCase->execute($code);
            $news = TempleNewsViewModel::fromEntity($entity);

            return view('pages.admin.temple-news.delete', [
                'item' => $news,
                'news' => $news,
                'templeNews' => $news,
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-news.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy tin tức.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.temple-news.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin xóa tin tức.',
                ]);
        }
    }

    public function destroy(string $code): RedirectResponse
    {
        try {
            $this->deleteTempleNewsUseCase->execute($code);

            return redirect()
                ->route('admin.temple-news.index')
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Xóa bài viết tin tức thành công.',
                ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-news.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy tin tức hoặc tin tức đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            return back()->with('toast', [
                'type' => 'danger',
                'message' => 'Đã xảy ra lỗi khi xóa bài viết tin tức: '.$e->getMessage(),
            ]);
        }
    }
}
