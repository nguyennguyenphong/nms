<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleEvent;

use App\Http\Controllers\Controller;
use App\Models\TempleInfo;
use App\Modules\Admin\Application\Services\TempleEvent\TempleEventDataTableService;
use App\Modules\Admin\Application\Services\TempleEvent\TempleEventService;
use App\Modules\Admin\Application\UseCases\TempleEvent\CreateTempleEventUseCase;
use App\Modules\Admin\Application\UseCases\TempleEvent\DeleteTempleEventUseCase;
use App\Modules\Admin\Application\UseCases\TempleEvent\GetAllTempleEventUseCase;
use App\Modules\Admin\Application\UseCases\TempleEvent\GetTempleEventDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleEvent\UpdateTempleEventUseCase;
use App\Modules\Admin\Application\UseCases\TempleEventCategory\GetTempleEventCategoryUseCase;
use App\Modules\Admin\Domain\Enums\EventStatus;
use App\Modules\Admin\Domain\Enums\EventType;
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
use Inertia\Inertia;
use Inertia\Response;

class TempleEventController extends Controller
{
    public function __construct(
        private readonly CreateTempleEventUseCase $createTempleEventUseCase,
        private readonly GetAllTempleEventUseCase $getAllTempleEventUseCase,
        private readonly GetTempleEventDetailUseCase $getTempleEventDetailUseCase,
        private readonly UpdateTempleEventUseCase $updateTempleEventUseCase,
        private readonly DeleteTempleEventUseCase $deleteTempleEventUseCase,
        private readonly GetTempleEventCategoryUseCase $getTempleEventCategoryUseCase,
        private readonly TempleEventService $service,
        private readonly TempleEventDataTableService $dataTableService,
    ) {}

    public function index(Request $request): Response|JsonResponse
    {
        $isInertiaRequest = $request->header('X-Inertia') === 'true';

        if (! $isInertiaRequest && ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json')) {
            return response()->json($this->dataTableService->handle($request));
        }

        $allowedSorts = [
            'title',
            'slug',
            'status',
            'start_date',
            'end_date',
            'created_at',
            'updated_at',
        ];
        $perPageOptions = [10, 25, 50, 100];

        $requestedSortBy = $request->query('sort_by', 'updated_at');
        $requestedSortDirection = $request->query('sort_dir', 'desc');
        $requestedPerPage = $request->query('per_page', 10);
        $requestedPage = $request->query('page', 1);

        $sortBy = is_string($requestedSortBy) && in_array($requestedSortBy, $allowedSorts, true)
            ? $requestedSortBy
            : 'updated_at';

        $filters = [
            'search' => $request->query('search'),
            'sort_by' => $sortBy,
            'sort_dir' => $requestedSortDirection === 'desc' ? 'desc' : 'asc',
            'per_page' => is_numeric($requestedPerPage) && in_array((int) $requestedPerPage, $perPageOptions, true)
                ? (int) $requestedPerPage
                : 10,
            'page' => is_numeric($requestedPage) ? max(1, (int) $requestedPage) : 1,
        ];

        $paginator = $this->getAllTempleEventUseCase->execute($filters);
        $events = $paginator->through(
            fn ($entity) => TempleEventViewModel::fromEntity($entity)
        );

        $stats = $this->service->getStats();

        return Inertia::render('admin/temple-event/index', [
            'events' => $events,
            'totalEvents' => $stats['total'],
            'totalActive' => $stats['active'],
            'totalDeleted' => $stats['deleted'],
            'totalHidden' => $stats['hidden'],
            'filters' => $filters,
            'urls' => [
                'index' => route('admin.temple-event.index'),
                'create' => route('admin.temple-event.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        $categories = $this->getTempleEventCategoryUseCase->execute();
        $categoriesViewModel = array_map(
            fn ($entity) => TempleEventCategoryViewModel::fromEntity($entity),
            $categories
        );

        $templeInfo = TempleInfo::query()->first(['contact_person', 'phone', 'email']);
        $contactRequired = ! $templeInfo || (blank($templeInfo->contact_person) && blank($templeInfo->phone) && blank($templeInfo->email));

        return Inertia::render('admin/temple-event/create', [
            'categories' => $categoriesViewModel,
            'eventTypes' => EventType::toSelectOptions(),
            'eventStatuses' => EventStatus::toSelectOptions(),
            'defaultContact' => [
                'contact_person' => $templeInfo?->contact_person ?? '',
                'contact_phone' => $templeInfo?->phone ?? '',
                'contact_email' => $templeInfo?->email ?? '',
            ],
            'contactRequired' => $contactRequired,
            'urls' => [
                'index' => route('admin.temple-event.index'),
                'store' => route('admin.temple-event.store'),
            ],
        ]);
    }

    public function detail(int $id): Response|RedirectResponse
    {
        try {
            $entity = $this->getTempleEventDetailUseCase->execute($id);
            $event = TempleEventViewModel::fromEntity($entity);
            $categories = $this->getTempleEventCategoryUseCase->execute();
            $categoriesViewModel = array_map(
                fn ($cat) => TempleEventCategoryViewModel::fromEntity($cat),
                $categories
            );

            return Inertia::render('admin/temple-event/show', [
                'item' => $event,
                'categories' => $categoriesViewModel,
                'eventTypes' => EventType::toSelectOptions(),
                'eventStatuses' => EventStatus::toSelectOptions(),
                'urls' => [
                    'index' => route('admin.temple-event.index'),
                    'update' => route('admin.temple-event.update', $id),
                    'deleteConfirmation' => route('admin.temple-event.confirmDelete', $id),
                ],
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
                ->route('admin.temple-event.detail', $entity->getId())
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

    public function update(TempleEventRequest $request, int $id): RedirectResponse
    {
        $data = $request->validated();

        $existing = null;
        try {
            $existing = $this->getTempleEventDetailUseCase->execute($id);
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
        } elseif ($data['remove_thumbnail'] ?? false) {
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
        } elseif ($data['remove_banner'] ?? false) {
            $data['banner'] = null;
        } else {
            if ($existing?->getBanner()) {
                $data['banner'] = $existing->getBanner();
            } else {
                unset($data['banner']);
            }
        }

        try {
            $result = $this->updateTempleEventUseCase->execute($id, $data);

            if (! $result->isDirty) {
                return redirect()
                    ->route('admin.temple-event.detail', $id)
                    ->with('toast', [
                        'type' => 'info',
                        'message' => 'Không có dữ liệu nào thay đổi.',
                    ]);
            }

            return redirect()
                ->route('admin.temple-event.detail', $id)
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

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        try {
            $entity = $this->getTempleEventDetailUseCase->execute($id);
            $event = TempleEventViewModel::fromEntity($entity);

            return Inertia::render('admin/temple-event/delete', [
                'item' => $event,
                'urls' => [
                    'index' => route('admin.temple-event.index'),
                    'delete' => route('admin.temple-event.delete', $id),
                ],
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

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteTempleEventUseCase->execute($id);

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
