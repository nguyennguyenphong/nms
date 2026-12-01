<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Retreat;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\Services\Retreat\RetreatDataTableService;
use App\Modules\Admin\Application\Services\Retreat\RetreatService;
use App\Modules\Admin\Application\UseCases\Retreat\CreateRetreatUseCase;
use App\Modules\Admin\Application\UseCases\Retreat\DeleteRetreatUseCase;
use App\Modules\Admin\Application\UseCases\Retreat\GetAllRetreatUseCase;
use App\Modules\Admin\Application\UseCases\Retreat\GetRetreatDetailUseCase;
use App\Modules\Admin\Application\UseCases\Retreat\GetTotalDeletedRetreatsUseCase;
use App\Modules\Admin\Application\UseCases\Retreat\GetTotalOngoingRetreatsUseCase;
use App\Modules\Admin\Application\UseCases\Retreat\GetTotalRetreatsUseCase;
use App\Modules\Admin\Application\UseCases\Retreat\UpdateRetreatUseCase;
use App\Modules\Admin\Application\UseCases\RetreatCategory\GetAllRetreatCategoryUseCase;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\Retreat\RetreatRequest;
use App\Modules\Admin\Presentation\ViewModels\Retreat\RetreatViewModel;
use App\Modules\Admin\Presentation\ViewModels\RetreatCategory\RetreatCategoryViewModel;
use App\Support\MediaStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Controller handling administration actions for Retreats.
 */
class RetreatController extends Controller
{
    public function __construct(
        private readonly CreateRetreatUseCase $createUseCase,
        private readonly GetAllRetreatUseCase $getAllUseCase,
        private readonly GetRetreatDetailUseCase $getDetailUseCase,
        private readonly UpdateRetreatUseCase $updateUseCase,
        private readonly DeleteRetreatUseCase $deleteUseCase,
        private readonly GetTotalRetreatsUseCase $getTotalRetreatsUseCase,
        private readonly GetTotalDeletedRetreatsUseCase $getTotalDeletedRetreatsUseCase,
        private readonly GetTotalOngoingRetreatsUseCase $getTotalOngoingRetreatsUseCase,
        private readonly GetAllRetreatCategoryUseCase $getAllCategoryUseCase,
        private readonly RetreatDataTableService $dataTableService,
        private readonly RetreatService $service,
    ) {}

    /**
     * Display a paginated listing of retreats (SSR Blade or JSON for DataTable).
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json') {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = [
            'search' => $request->query('search'),
            'retreat_category_id' => $request->query('retreat_category_id'),
            'status' => $request->query('status'),
            'sort_by' => $request->query('sort_by', 'id'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => (int) $request->query('per_page', 10),
            'page' => (int) $request->query('page', 1),
        ];

        $paginator = $this->getAllUseCase->execute($filters);
        $paginator->through(fn ($entity) => RetreatViewModel::fromEntity($entity));

        $totalRetreats = $this->service->getTotalRetreats();
        $totalDeletedRetreats = $this->service->getTotalDeletedRetreats();
        $totalHiddenEvents = $this->service->getTotalHiddenRetreats();
        $totalOngoingRetreats = $this->service->getTotalOngoingRetreats();
        $currentTime = current_datetime();

        $categories = $this->getAllCategoryUseCase->execute([], false);
        $categoriesViewModel = array_map(
            fn ($e) => RetreatCategoryViewModel::fromEntity($e),
            $categories
        );

        return view('pages.admin.retreat.index', [
            'items' => $paginator,
            'retreats' => $paginator,
            'currentTime' => $currentTime,
            'totalEvents' => $totalRetreats,
            'totalRetreats' => $totalRetreats,
            'totalDeletedEvents' => $totalDeletedRetreats,
            'totalDeletedRetreats' => $totalDeletedRetreats,
            'totalHiddenEvents' => $totalHiddenEvents,
            'totalHiddenRetreats' => $totalHiddenEvents,
            'totalOngoingRetreats' => $totalOngoingRetreats,
            'categories' => $categoriesViewModel,
        ]);
    }

    /**
     * Backward-compatible alias for index.
     */
    public function showViewListRetreat(Request $request): View|JsonResponse
    {
        return $this->index($request);
    }

    /**
     * Show the form for creating a new retreat.
     */
    public function create(): View
    {
        $categories = $this->getAllCategoryUseCase->execute([], false);
        $categoriesViewModel = array_map(
            fn ($e) => RetreatCategoryViewModel::fromEntity($e),
            $categories
        );

        return view('pages.admin.retreat.create', [
            'categories' => $categoriesViewModel,
        ]);
    }

    /**
     * Backward-compatible alias for create.
     */
    public function showViewCreateRetreat(): View
    {
        return $this->create();
    }

    /**
     * Display the specified retreat detail/edit view (GET).
     */
    public function detail(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $retreat = RetreatViewModel::fromEntity($entity);

            $categories = $this->getAllCategoryUseCase->execute([], false);
            $categoriesViewModel = array_map(
                fn ($cat) => RetreatCategoryViewModel::fromEntity($cat),
                $categories
            );

            return view('pages.admin.retreat.show', [
                'item' => $retreat,
                'retreat' => $retreat,
                'categories' => $categoriesViewModel,
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.retreat.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy khóa tu hoặc khóa tu đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.retreat.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin khóa tu.',
                ]);
        }
    }

    /**
     * Backward-compatible aliases for detail/edit/review.
     */
    public function showViewEditRetreat(string $code): View|RedirectResponse
    {
        return $this->detail($code);
    }

    public function showViewReviewRetreat(string $code): View|RedirectResponse
    {
        return $this->detail($code);
    }

    /**
     * Store a newly created retreat in storage.
     */
    public function store(RetreatRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            $path = MediaStorage::store($request->file('thumbnail'), 'retreats');
            $data['thumbnail'] = 'storage/'.$path;
        } elseif (! isset($data['thumbnail']) || ! is_string($data['thumbnail']) || str_starts_with($data['thumbnail'], '{')) {
            unset($data['thumbnail']);
        }

        if ($request->hasFile('banner')) {
            $path = MediaStorage::store($request->file('banner'), 'retreats');
            $data['banner'] = 'storage/'.$path;
        } elseif (! isset($data['banner']) || ! is_string($data['banner']) || str_starts_with($data['banner'], '{')) {
            unset($data['banner']);
        }

        if ($request->hasFile('avatar')) {
            $path = MediaStorage::store($request->file('avatar'), 'retreats');
            $data['avatar'] = 'storage/'.$path;
        } elseif (! isset($data['avatar']) || ! is_string($data['avatar']) || str_starts_with($data['avatar'], '{')) {
            unset($data['avatar']);
        }

        try {
            $this->createUseCase->execute($data);

            return redirect()
                ->route('admin.retreat.index')
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Tạo khóa tu thành công.',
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
                    'message' => 'Đã xảy ra lỗi khi tạo khóa tu: '.$e->getMessage(),
                ]);
        }
    }

    /**
     * Update the specified retreat in storage with optimistic locking (PUT).
     */
    public function update(RetreatRequest $request, string $code): RedirectResponse
    {
        $data = $request->validated();

        $existing = null;
        try {
            $existing = $this->getDetailUseCase->execute($code);
        } catch (\Throwable $e) {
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
                $path = MediaStorage::store($uploadedThumb, 'retreats');
                $data['thumbnail'] = 'storage/'.$path;
            }
        } elseif (! empty($data['remove_thumbnail']) && ((int) $data['remove_thumbnail'] === 1 || $data['remove_thumbnail'] === true)) {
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
                $path = MediaStorage::store($uploadedBanner, 'retreats');
                $data['banner'] = 'storage/'.$path;
            }
        } elseif (! empty($data['remove_banner']) && ((int) $data['remove_banner'] === 1 || $data['remove_banner'] === true)) {
            $data['banner'] = null;
        } else {
            if ($existing?->getBanner()) {
                $data['banner'] = $existing->getBanner();
            } else {
                unset($data['banner']);
            }
        }

        // Handle avatar comparison
        if ($request->hasFile('avatar')) {
            $uploadedAvatar = $request->file('avatar');
            $existingAvatar = $existing?->getAvatar();
            $isSameAvatar = false;

            if (! empty($existingAvatar)) {
                $cleanPath = ltrim(str_replace('storage/', '', $existingAvatar), '/');
                $diskPath = Storage::disk('public')->path($cleanPath);
                if (file_exists($diskPath) && md5_file($uploadedAvatar->getRealPath()) === md5_file($diskPath)) {
                    $isSameAvatar = true;
                }
            }

            if ($isSameAvatar) {
                $data['avatar'] = $existingAvatar;
            } else {
                $path = MediaStorage::store($uploadedAvatar, 'retreats');
                $data['avatar'] = 'storage/'.$path;
            }
        } elseif (! empty($data['remove_avatar']) && ((int) $data['remove_avatar'] === 1 || $data['remove_avatar'] === true)) {
            $data['avatar'] = null;
        } else {
            if ($existing?->getAvatar()) {
                $data['avatar'] = $existing->getAvatar();
            } else {
                unset($data['avatar']);
            }
        }

        try {
            $result = $this->updateUseCase->execute($code, $data);

            if (! $result->isDirty) {
                return redirect()
                    ->route('admin.retreat.detail', $code)
                    ->with('toast', [
                        'type' => 'info',
                        'message' => 'Không có dữ liệu nào thay đổi.',
                    ]);
            }

            return redirect()
                ->route('admin.retreat.detail', $code)
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Cập nhật khóa tu thành công.',
                ]);
        } catch (ConcurrencyException $e) {
            return back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.',
                ]);
        } catch (BusinessException|\InvalidArgumentException $e) {
            return back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => $e->getMessage(),
                ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.retreat.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy khóa tu hoặc khóa tu đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Đã xảy ra lỗi khi cập nhật khóa tu: '.$e->getMessage(),
                ]);
        }
    }

    /**
     * Display confirmation screen before deleting the retreat.
     */
    public function confirmDelete(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $retreat = RetreatViewModel::fromEntity($entity);

            return view('pages.admin.retreat.delete', [
                'item' => $retreat,
                'retreat' => $retreat,
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.retreat.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy khóa tu.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.retreat.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin xóa khóa tu.',
                ]);
        }
    }

    /**
     * Soft delete the specified retreat (DELETE).
     */
    public function destroy(string $code): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($code);

            return redirect()
                ->route('admin.retreat.index')
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Xóa khóa tu thành công.',
                ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.retreat.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy khóa tu hoặc khóa tu đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            return back()->with('toast', [
                'type' => 'danger',
                'message' => 'Đã xảy ra lỗi khi xóa khóa tu: '.$e->getMessage(),
            ]);
        }
    }
}
