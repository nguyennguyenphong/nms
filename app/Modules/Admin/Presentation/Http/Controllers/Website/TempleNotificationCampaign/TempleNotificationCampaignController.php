<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNotificationCampaign;

use App\Modules\Admin\Application\UseCases\TempleNotificationCampaign\CreateTempleNotificationCampaignUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationCampaign\GetAllTempleNotificationCampaignUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationCampaign\GetTempleNotificationCampaignDetailUseCase;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleNotificationCampaign\TempleNotificationCampaignRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleNotificationCampaign\TempleNotificationCampaignDetailViewModel;
use App\Modules\Admin\Presentation\ViewModels\TempleNotificationCampaign\TempleNotificationCampaignViewModel;
use App\Modules\Admin\Application\Services\TempleNotificationCampaign\TempleNotificationCampaignDataTableService;
use App\Modules\Admin\Application\Services\TempleNotificationCampaign\TempleNotificationCampaignService;
use App\Http\Controllers\Controller;
use App\Models\TempleNotificationCategory;
use App\Models\TempleNotificationTemplate;
use App\Support\HtmlContentSanitizer;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Class TempleNotificationCampaignController
 *
 * Web Administration Controller for managing Temple Notification Campaigns.
 */
class TempleNotificationCampaignController extends Controller
{
    /**
     * TempleNotificationCampaignController constructor.
     */
    public function __construct(
        private readonly CreateTempleNotificationCampaignUseCase $createUseCase,
        private readonly GetAllTempleNotificationCampaignUseCase $getAllUseCase,
        private readonly GetTempleNotificationCampaignDetailUseCase $getDetailUseCase,
        private readonly TempleNotificationCampaignService $service,
        private readonly TempleNotificationCampaignDataTableService $dataTableService,
        private readonly HtmlContentSanitizer $htmlContentSanitizer,
    ) {}

    /**
     * Display a listing of the campaigns with pagination, filters, and statistics.
     *
     * @return View|JsonResponse
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json') {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = [
            'search' => $request->query('search'),
            'notification_category_id' => $request->query('notification_category_id'),
            'status' => $request->query('status'),
            'sort_by' => $request->query('sort_by', 'id'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => $this->perPage($request),
            'page' => max(1, (int) $request->query('page', 1)),
        ];

        $paginator = $this->getAllUseCase->execute($filters);
        $paginator->through(fn ($entity) => TempleNotificationCampaignViewModel::fromEntity($entity));

        $totalCampaigns = $this->service->getTotalCampaigns();
        $totalDeletedData = $this->service->getTotalDeletedData();
        $totalDraftData = $this->service->getTotalDraftData();
        $currentTime = current_datetime();

        $categories = TempleNotificationCategory::query()
            ->where('is_active', 1)
            ->orderBy('display_order', 'asc')
            ->get();

        return view('pages.admin.temple-notification-campaign.index', [
            'items' => $paginator,
            'campaigns' => $paginator,
            'templeNotificationCampaigns' => $paginator,
            'totalCampaigns' => $totalCampaigns,
            'totalDeletedData' => $totalDeletedData,
            'totalDraftData' => $totalDraftData,
            'totalHiddenData' => $totalDraftData,
            'currentTime' => $currentTime,
            'categories' => $categories,
        ]);
    }

    /**
     * Show the form for creating a new campaign.
     *
     * @return View|Factory
     */
    public function create()
    {
        $categories = TempleNotificationCategory::query()
            ->where('is_active', 1)
            ->orderBy('display_order', 'asc')
            ->get();
        $templates = $this->getAvailableTemplates();

        return view('pages.admin.temple-notification-campaign.create', [
            'categories' => $categories,
            'templates' => $templates,
        ]);
    }

    /**
     * Store a newly created campaign in storage.
     */
    public function store(TempleNotificationCampaignRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $entity = $this->createUseCase->execute($data);

            return redirect()
                ->route('admin.temple-notification-campaign.detail', $entity->getCode())
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Tạo chiến dịch thông báo thành công!',
                ]);
        } catch (BusinessException $e) {
            return back()->withInput()->with('toast', [
                'type' => 'error',
                'message' => $e->getMessage(),
            ]);
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->with('toast', [
                'type' => 'error',
                'message' => 'Không thể tạo chiến dịch thông báo. Vui lòng thử lại.',
            ]);
        }
    }

    /**
     * Display the specified campaign details.
     *
     * @return View|Factory|RedirectResponse
     */
    public function detail(string $code)
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $viewModel = TempleNotificationCampaignDetailViewModel::fromEntity($entity);

            return view('pages.admin.temple-notification-campaign.show', [
                'item' => $viewModel,
                'campaign' => $viewModel,
                'templeNotificationCampaign' => $viewModel,
                'descriptionHtml' => $this->htmlContentSanitizer->sanitize((string) $viewModel->description, 'full'),
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.temple-notification-campaign.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy chiến dịch thông báo hoặc chiến dịch đã bị xóa.',
            ]);
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('admin.temple-notification-campaign.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không thể tải thông tin chiến dịch thông báo.',
            ]);
        }
    }

    private function getAvailableTemplates(): Collection
    {
        return TempleNotificationTemplate::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    private function perPage(Request $request): int
    {
        $perPage = (int) $request->query('per_page', 10);

        return $perPage > 0 && $perPage <= 200 ? $perPage : 10;
    }
}
