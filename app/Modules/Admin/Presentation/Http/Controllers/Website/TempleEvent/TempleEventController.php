<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleEvent;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\Services\TempleEvent\TempleEventDataTableService;
use App\Modules\Admin\Application\UseCases\TempleEvent\CreateTempleEventUseCase;
use App\Modules\Admin\Application\UseCases\TempleEvent\DeleteTempleEventUseCase;
use App\Modules\Admin\Application\UseCases\TempleEvent\GetAllTempleEventUseCase;
use App\Modules\Admin\Application\UseCases\TempleEvent\GetTempleEventDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleEvent\GetTotalDeletedEventsUseCase;
use App\Modules\Admin\Application\UseCases\TempleEvent\GetTotalEventsUseCase;
use App\Modules\Admin\Application\UseCases\TempleEvent\GetTotalHiddenEventsUseCase;
use App\Modules\Admin\Application\UseCases\TempleEvent\UpdateTempleEventUseCase;
use App\Modules\Admin\Application\UseCases\TempleEventCategory\GetTempleEventCategoryUseCase;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleEvent\TempleEventRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleEvent\TempleEventViewModel;
use App\Modules\Admin\Presentation\ViewModels\TempleEventCategory\TempleEventCategoryViewModel;
use App\Support\MediaStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TempleEventController extends Controller
{
    public function __construct(
        private readonly CreateTempleEventUseCase $createTempleEventUseCase,
        private readonly GetAllTempleEventUseCase $getAllTempleEventUseCase,
        private readonly GetTempleEventDetailUseCase $getTempleEventDetailUseCase,
        private readonly UpdateTempleEventUseCase $updateTempleEventUseCase,
        private readonly DeleteTempleEventUseCase $deleteTempleEventUseCase,
        private readonly GetTotalEventsUseCase $getTotalEventsUseCase,
        private readonly GetTotalDeletedEventsUseCase $getTotalDeletedEventsUseCase,
        private readonly GetTotalHiddenEventsUseCase $getTotalHiddenEventsUseCase,
        private readonly GetTempleEventCategoryUseCase $getTempleEventCategoryUseCase,
        private readonly TempleEventDataTableService $dataTableService,
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json') {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = [
            'search' => $request->query('search'),
            'sort_by' => $request->query('sort_by', 'id'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => $request->query('per_page', 10),
        ];

        $paginator = $this->getAllTempleEventUseCase->execute($filters);

        $events = $paginator->through(
            fn ($entity) => TempleEventViewModel::fromEntity($entity)
        );

        $currentTime = current_datetime();

        $totalEvents = $this->getTotalEventsUseCase->execute();
        $totalDeletedEvents = $this->getTotalDeletedEventsUseCase->execute();
        $totalHiddenEvents = $this->getTotalHiddenEventsUseCase->execute();

        return view('pages.admin.temple-event.index', [
            'events' => $events,
            'items' => $events,
            'templeEvents' => $events,
            'currentTime' => $currentTime,
            'totalEvents' => $totalEvents,
            'totalDeletedEvents' => $totalDeletedEvents,
            'totalHiddenEvents' => $totalHiddenEvents,
        ]);
    }

    public function create(): View
    {
        $categories = $this->getTempleEventCategoryUseCase->execute();
        $categoriesViewModel = array_map(
            fn ($entity) => TempleEventCategoryViewModel::fromEntity($entity),
            $categories
        );

        return view('pages.admin.temple-event.create', [
            'categories' => $categoriesViewModel,
        ]);
    }

    public function detail(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getTempleEventDetailUseCase->execute($code);
            $event = TempleEventViewModel::fromEntity($entity);
            $categories = $this->getTempleEventCategoryUseCase->execute();
            $categoriesViewModel = array_map(
                fn ($cat) => TempleEventCategoryViewModel::fromEntity($cat),
                $categories
            );

            return view('pages.admin.temple-event.show', [
                'item' => $event,
                'event' => $event,
                'templeEvent' => $event,
                'categories' => $categoriesViewModel,
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-event.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy sự kiện hoặc sự kiện đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.temple-event.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin sự kiện.',
                ]);
        }
    }

    public function store(TempleEventRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            $path = MediaStorage::store($request->file('thumbnail'), 'temple-events');
            $data['thumbnail'] = 'storage/'.$path;
        } elseif (! isset($data['thumbnail']) || ! is_string($data['thumbnail']) || str_starts_with($data['thumbnail'], '{')) {
            unset($data['thumbnail']);
        }

        if ($request->hasFile('banner')) {
            $path = MediaStorage::store($request->file('banner'), 'temple-events');
            $data['banner'] = 'storage/'.$path;
        } elseif (! isset($data['banner']) || ! is_string($data['banner']) || str_starts_with($data['banner'], '{')) {
            unset($data['banner']);
        }

        try {
            $entity = $this->createTempleEventUseCase->execute($data);

            return redirect()
                ->route('admin.temple-event.detail', $entity->getCode())
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Tạo sự kiện thành công.',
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
                    'message' => 'Đã xảy ra lỗi khi tạo sự kiện: '.$e->getMessage(),
                ]);
        }
    }

    public function update(TempleEventRequest $request, string $code): RedirectResponse
    {
        $data = $request->validated();

        $existing = null;
        try {
            $existing = $this->getTempleEventDetailUseCase->execute($code);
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
                $path = MediaStorage::store($uploadedThumb, 'temple-events');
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
                $path = MediaStorage::store($uploadedBanner, 'temple-events');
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
            $result = $this->updateTempleEventUseCase->execute($code, $data);

            if (! $result->isDirty) {
                return redirect()
                    ->route('admin.temple-event.detail', $code)
                    ->with('toast', [
                        'type' => 'info',
                        'message' => 'Không có dữ liệu nào thay đổi.',
                    ]);
            }

            return redirect()
                ->route('admin.temple-event.detail', $code)
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Cập nhật sự kiện thành công.',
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
                ->route('admin.temple-event.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy sự kiện hoặc sự kiện đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Đã xảy ra lỗi khi cập nhật sự kiện: '.$e->getMessage(),
                ]);
        }
    }

    public function confirmDelete(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getTempleEventDetailUseCase->execute($code);
            $event = TempleEventViewModel::fromEntity($entity);

            return view('pages.admin.temple-event.delete', [
                'item' => $event,
                'event' => $event,
                'templeEvent' => $event,
            ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-event.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy sự kiện.',
                ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.temple-event.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không thể tải thông tin xóa sự kiện.',
                ]);
        }
    }

    public function destroy(string $code): RedirectResponse
    {
        try {
            $this->deleteTempleEventUseCase->execute($code);

            return redirect()
                ->route('admin.temple-event.index')
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Xóa sự kiện thành công.',
                ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.temple-event.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy sự kiện hoặc sự kiện đã bị xóa.',
                ]);
        } catch (\Throwable $e) {
            return back()->with('toast', [
                'type' => 'danger',
                'message' => 'Đã xảy ra lỗi khi xóa sự kiện: '.$e->getMessage(),
            ]);
        }
    }
}
