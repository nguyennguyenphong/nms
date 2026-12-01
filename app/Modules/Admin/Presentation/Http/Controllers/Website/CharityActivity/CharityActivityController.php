<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\CharityActivity;

use App\Http\Controllers\Controller;
use App\Models\DonationFund;
use App\Models\ExportTemplate;
use App\Models\Model as ModelRegistry;
use App\Models\TempleInfo;
use App\Models\TempleTag;
use App\Modules\Admin\Application\Services\CharityActivity\CharityActivityDataTableService;
use App\Modules\Admin\Application\Services\ExportTemplate\DynamicPdfExportService;
use App\Modules\Admin\Application\UseCases\CharityActivity\CreateCharityActivityUseCase;
use App\Modules\Admin\Application\UseCases\CharityActivity\DeleteCharityActivityUseCase;
use App\Modules\Admin\Application\UseCases\CharityActivity\GetAllCharityActivityUseCase;
use App\Modules\Admin\Application\UseCases\CharityActivity\GetCharityActivityDetailUseCase;
use App\Modules\Admin\Application\UseCases\CharityActivity\GetTotalCancelledCharityActivityUseCase;
use App\Modules\Admin\Application\UseCases\CharityActivity\GetTotalCharityActivityUseCase;
use App\Modules\Admin\Application\UseCases\CharityActivity\GetTotalDeletedCharityActivityUseCase;
use App\Modules\Admin\Application\UseCases\CharityActivity\UpdateCharityActivityStatusUseCase;
use App\Modules\Admin\Application\UseCases\CharityActivity\UpdateCharityActivityUseCase;
use App\Modules\Admin\Application\UseCases\DonationFund\GetAllDonationFundUseCase;
use App\Modules\Admin\Domain\Enums\CharityActivityStatus;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\CharityActivity\CharityActivityRequest;
use App\Modules\Admin\Presentation\ViewModels\CharityActivity\CharityActivityViewModel;
use App\Support\MediaStorage;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * Class CharityActivityController
 *
 * Controller handling web operations for Charity Activity management.
 */
class CharityActivityController extends Controller
{
    public function __construct(
        private readonly CreateCharityActivityUseCase $createUseCase,
        private readonly GetAllCharityActivityUseCase $getAllUseCase,
        private readonly GetCharityActivityDetailUseCase $getDetailUseCase,
        private readonly UpdateCharityActivityUseCase $updateUseCase,
        private readonly UpdateCharityActivityStatusUseCase $updateStatusUseCase,
        private readonly DeleteCharityActivityUseCase $deleteUseCase,
        private readonly GetAllDonationFundUseCase $getAllFundUseCase,
        private readonly GetTotalCharityActivityUseCase $getTotalUseCase,
        private readonly GetTotalDeletedCharityActivityUseCase $getTotalDeletedUseCase,
        private readonly GetTotalCancelledCharityActivityUseCase $getTotalCancelledUseCase,
        private readonly DynamicPdfExportService $dynamicPdfExportService,
        private readonly CharityActivityDataTableService $dataTableService,
    ) {}

    /**
     * Display a paginated list of charity activities with metric counters.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json') {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = [
            'search' => $request->query('search'),
            'status' => $request->query('status'),
            'fund_id' => $request->query('fund_id'),
            'sort_by' => $request->query('sort_by', 'id'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => (int) $request->query('per_page', 10),
        ];

        $paginator = $this->getAllUseCase->execute($filters);
        $paginator->through(fn ($entity) => CharityActivityViewModel::fromEntity($entity));

        $totalActivities = $this->getTotalUseCase->execute();
        $totalDeletedData = $this->getTotalDeletedUseCase->execute();
        $totalHiddenData = $this->getTotalCancelledUseCase->execute();
        $currentTime = Carbon::now()->format('d-m-Y H:i');

        return view('pages.admin.charity-activity.index', [
            'charityActivities' => $paginator,
            'totalActivities' => $totalActivities,
            'totalDeletedData' => $totalDeletedData,
            'totalHiddenData' => $totalHiddenData,
            'currentTime' => $currentTime,
        ]);
    }

    /**
     * Show the create form.
     */
    public function create()
    {
        $donationFunds = $this->getFundSelectOptions();
        $tagsOptions = $this->getTagSelectOptions();

        return view('pages.admin.charity-activity.create', [
            'donationFunds' => $donationFunds,
            'tagsOptions' => $tagsOptions,
        ]);
    }

    /**
     * Store a newly created charity activity and redirect to the edit screen.
     */
    public function store(CharityActivityRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            $path = MediaStorage::store($request->file('thumbnail'), 'charity-activities');
            $data['thumbnail'] = 'storage/'.$path;
        } elseif (! isset($data['thumbnail']) || ! is_string($data['thumbnail']) || str_starts_with($data['thumbnail'], '{')) {
            unset($data['thumbnail']);
        }

        if ($request->hasFile('banner')) {
            $path = MediaStorage::store($request->file('banner'), 'charity-activities');
            $data['banner'] = 'storage/'.$path;
        } elseif (! isset($data['banner']) || ! is_string($data['banner']) || str_starts_with($data['banner'], '{')) {
            unset($data['banner']);
        }

        $activity = $this->createUseCase->execute($data);

        return redirect()
            ->route('admin.charity-activity.detail', ['code' => $activity->getCode()])
            ->with('toast', [
                'type' => 'success',
                'message' => 'Tạo hoạt động thiện nguyện thành công.',
            ]);
    }

    /**
     * Show the detail form for the specified charity activity.
     */
    public function detail(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $viewModel = CharityActivityViewModel::fromEntity($entity);
            $donationFunds = $this->getFundSelectOptions($entity->getFundId());
            $tagsOptions = $this->getTagSelectOptions();

            return view('pages.admin.charity-activity.show', [
                'charityActivity' => $viewModel,
                'item' => $viewModel,
                'donationFunds' => $donationFunds,
                'tagsOptions' => $tagsOptions,
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.charity-activity.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy hoạt động thiện nguyện hoặc hoạt động đã bị xóa.',
            ]);
        }
    }

    /**
     * Compatibility alias for detail view.
     */
    public function edit(string $code): View|RedirectResponse
    {
        return $this->detail($code);
    }

    /**
     * Update the specified charity activity with optimistic locking.
     */
    public function update(CharityActivityRequest $request, string $code): RedirectResponse
    {
        $data = $request->validated();

        $existing = null;
        try {
            $existing = $this->getDetailUseCase->execute($code);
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
                $path = MediaStorage::store($uploadedThumb, 'charity-activities');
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
                $path = MediaStorage::store($uploadedBanner, 'charity-activities');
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
            $result = $this->updateUseCase->execute($code, $data);

            if (! $result->isDirty) {
                return redirect()
                    ->route('admin.charity-activity.detail', ['code' => $code])
                    ->with('toast', [
                        'type' => 'info',
                        'message' => 'Không có dữ liệu nào thay đổi.',
                    ]);
            }

            return redirect()
                ->route('admin.charity-activity.detail', ['code' => $code])
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Cập nhật hoạt động thiện nguyện thành công.',
                ]);
        } catch (ConcurrencyException $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('toast', [
                    'type' => 'error',
                    'message' => 'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.',
                ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.charity-activity.index')
                ->with('toast', [
                    'type' => 'error',
                    'message' => 'Không tìm thấy hoạt động thiện nguyện hoặc hoạt động đã bị xóa.',
                ]);
        }
    }

    /**
     * Update charity activity status via modal with optimistic locking.
     */
    public function updateStatus(Request $request, string $code): RedirectResponse
    {
        $request->validate([
            'status' => ['required', Rule::enum(CharityActivityStatus::class)],
            'version' => 'nullable|integer|min:1',
        ]);

        try {
            $version = $request->filled('version') ? (int) $request->input('version') : null;
            $this->updateStatusUseCase->execute($code, $request->input('status'), null, $version);

            return redirect()
                ->back()
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Cập nhật trạng thái hoạt động thiện nguyện thành công.',
                ]);
        } catch (ConcurrencyException $e) {
            return redirect()
                ->back()
                ->with('toast', [
                    'type' => 'error',
                    'message' => 'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.',
                ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.charity-activity.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy hoạt động thiện nguyện hoặc hoạt động đã bị xóa.',
            ]);
        }
    }

    /**
     * Show the delete confirmation page.
     */
    public function confirmDelete(string $code)
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $viewModel = CharityActivityViewModel::fromEntity($entity);

            return view('pages.admin.charity-activity.delete', [
                'charityActivity' => $viewModel,
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.charity-activity.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy hoạt động thiện nguyện hoặc hoạt động đã bị xóa.',
            ]);
        }
    }

    /**
     * Soft delete the specified charity activity.
     */
    public function destroy(string $code): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($code);

            return redirect()
                ->route('admin.charity-activity.index')
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Xóa hoạt động thiện nguyện thành công.',
                ]);
        } catch (NotFoundException $e) {
            return redirect()
                ->route('admin.charity-activity.index')
                ->with('toast', [
                    'type' => 'error',
                    'message' => 'Không tìm thấy hoạt động thiện nguyện hoặc hoạt động đã bị xóa.',
                ]);
        }
    }

    /**
     * Export the specified charity activity to PDF.
     */
    public function exportPdf(string $code)
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $viewModel = CharityActivityViewModel::fromEntity($entity);
            $templeInfo = TempleInfo::query()->first();

            $dateTime = Carbon::now()->format('dmYHis');
            $filename = sprintf('%s_%s.pdf', $viewModel->code, $dateTime);

            return $this->dynamicPdfExportService->renderAndDownload(
                modelCode: 'charity_activities',
                data: [
                    'item' => $viewModel,
                    'templeInfo' => $templeInfo,
                ],
                fallbackView: 'pages.admin.charity-activity.pdf',
                filename: $filename
            );
        } catch (NotFoundException $e) {
            return redirect()->route('admin.charity-activity.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy hoạt động thiện nguyện hoặc hoạt động đã bị xóa.',
            ]);
        }
    }

    /**
     * Redirect to the export template editor for Charity Activities.
     */
    public function editTemplate(): RedirectResponse
    {
        $model = ModelRegistry::query()
            ->where('code', 'charity_activities')
            ->orWhere('table_name', 'charity_activities')
            ->first();

        if ($model) {
            $template = ExportTemplate::query()
                ->where('model_id', $model->id)
                ->where('is_active', 1)
                ->first();

            if ($template) {
                return redirect()->route('admin.template-export.show', $template->code);
            }

            return redirect()->route('admin.template-export.list', ['model_id' => $model->id])->with('toast', [
                'type' => 'info',
                'message' => 'Vui lòng chọn hoặc khởi tạo mẫu template xuất file cho '.($model->display_name ?? 'Hoạt động thiện nguyện').'.',
            ]);
        }

        return redirect()->route('admin.template-export.list');
    }

    /**
     * Retrieve active donation fund select options.
     */
    private function getFundSelectOptions(?int $currentFundId = null): array
    {
        $funds = DonationFund::query()
            ->where(function ($query) use ($currentFundId) {
                $query->where('is_active', 1);
                if ($currentFundId !== null) {
                    $query->orWhere('id', $currentFundId);
                }
            })
            ->orderBy('display_order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        $options = [];
        foreach ($funds as $fund) {
            $isInactive = (int) $fund->is_active === 0;
            $options[] = [
                'label' => $fund->fund_name.($isInactive ? ' (Đang ẩn)' : ''),
                'value' => $fund->id,
            ];
        }

        return $options;
    }

    /**
     * Retrieve available tag select options.
     */
    private function getTagSelectOptions(): array
    {
        return TempleTag::query()
            ->orderBy('name', 'asc')
            ->get(['id', 'name'])
            ->map(fn ($tag) => [
                'label' => $tag->name,
                'value' => (string) $tag->id,
            ])
            ->all();
    }
}
