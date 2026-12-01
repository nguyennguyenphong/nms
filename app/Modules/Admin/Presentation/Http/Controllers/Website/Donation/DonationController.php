<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Donation;

use App\Http\Controllers\Controller;
use App\Models\Buddhist;
use App\Models\CharityActivity;
use App\Models\DonationFund;
use App\Models\ExportTemplate;
use App\Models\Model;
use App\Models\TempleEvent;
use App\Models\TempleInfo;
use App\Modules\Admin\Application\Services\Donation\DonationDataTableService;
use App\Modules\Admin\Application\Services\ExportTemplate\DynamicPdfExportService;
use App\Modules\Admin\Application\UseCases\Donation\CreateDonationUseCase;
use App\Modules\Admin\Application\UseCases\Donation\DeleteDonationUseCase;
use App\Modules\Admin\Application\UseCases\Donation\GetAllDonationUseCase;
use App\Modules\Admin\Application\UseCases\Donation\GetDonationDetailUseCase;
use App\Modules\Admin\Application\UseCases\Donation\GetTotalAmountConfirmedUseCase;
use App\Modules\Admin\Application\UseCases\Donation\GetTotalConfirmedDonationsUseCase;
use App\Modules\Admin\Application\UseCases\Donation\GetTotalDeletedDonationsUseCase;
use App\Modules\Admin\Application\UseCases\Donation\GetTotalDonationsUseCase;
use App\Modules\Admin\Application\UseCases\Donation\GetTotalPendingDonationsUseCase;
use App\Modules\Admin\Application\UseCases\Donation\UpdateDonationStatusUseCase;
use App\Modules\Admin\Application\UseCases\Donation\UpdateDonationUseCase;
use App\Modules\Admin\Domain\Enums\DonationStatus;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\Donation\DonationRequest;
use App\Modules\Admin\Presentation\ViewModels\Donation\DonationDetailViewModel;
use App\Modules\Admin\Presentation\ViewModels\Donation\DonationViewModel;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Controller handling donation operations within the administrative portal.
 * Follows the standard workflow defined by TempleAbbot (no show interface, redirects to edit on create/update).
 */
class DonationController extends Controller
{
    public function __construct(
        private readonly CreateDonationUseCase $createUseCase,
        private readonly GetAllDonationUseCase $getAllUseCase,
        private readonly GetDonationDetailUseCase $getDetailUseCase,
        private readonly UpdateDonationUseCase $updateUseCase,
        private readonly DeleteDonationUseCase $deleteUseCase,
        private readonly UpdateDonationStatusUseCase $updateStatusUseCase,
        private readonly GetTotalDonationsUseCase $getTotalDonationsUseCase,
        private readonly GetTotalDeletedDonationsUseCase $getTotalDeletedDonationsUseCase,
        private readonly GetTotalPendingDonationsUseCase $getTotalPendingDonationsUseCase,
        private readonly GetTotalConfirmedDonationsUseCase $getTotalConfirmedDonationsUseCase,
        private readonly GetTotalAmountConfirmedUseCase $getTotalAmountConfirmedUseCase,
        private readonly DynamicPdfExportService $dynamicPdfExportService,
        private readonly DonationDataTableService $dataTableService,
    ) {}

    /**
     * Display a listing of donations with search, filtering, and metric summaries.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json') {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = [
            'search' => $request->query('search'),
            'fund_id' => $request->query('fund_id'),
            'status' => $request->query('status'),
            'payment_method' => $request->query('payment_method'),
            'charity_activity_id' => $request->query('charity_activity_id'),
            'sort_by' => $request->query('sort_by', 'id'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => $request->query('per_page', 10),
        ];

        $paginator = $this->getAllUseCase->execute($filters);

        $items = $paginator->through(
            fn ($entity) => DonationViewModel::fromEntity($entity)
        );

        $totalDonations = $this->getTotalDonationsUseCase->execute();
        $totalDeletedDonations = $this->getTotalDeletedDonationsUseCase->execute();
        $totalPendingDonations = $this->getTotalPendingDonationsUseCase->execute();
        $totalConfirmedDonations = $this->getTotalConfirmedDonationsUseCase->execute();
        $totalAmountConfirmed = $this->getTotalAmountConfirmedUseCase->execute();

        $this->ensureDefaultFundExists();

        $funds = DonationFund::query()->where('is_active', 1)->orderBy('display_order', 'asc')->get();
        $charityActivities = CharityActivity::query()->orderBy('id', 'desc')->get();
        $currentTime = Carbon::now()->format('d-m-Y H:i');

        return view('pages.admin.donation.index', [
            'items' => $items,
            'currentTime' => $currentTime,
            'totalDonations' => $totalDonations,
            'totalDeletedDonations' => $totalDeletedDonations,
            'totalPendingDonations' => $totalPendingDonations,
            'totalConfirmedDonations' => $totalConfirmedDonations,
            'totalAmountConfirmed' => $totalAmountConfirmed,
            'funds' => $funds,
            'charityActivities' => $charityActivities,
        ]);
    }

    /**
     * Show the form for creating a new donation record.
     */
    public function create(): View
    {
        $this->ensureDefaultFundExists();

        $funds = DonationFund::query()->where('is_active', 1)->orderBy('display_order', 'asc')->get();
        $buddhists = Buddhist::query()->orderBy('full_name', 'asc')->get();
        $events = TempleEvent::query()->where('status', 'published')->orderBy('id', 'desc')->get();
        $charityActivities = CharityActivity::query()->orderBy('id', 'desc')->get();

        return view('pages.admin.donation.create', [
            'funds' => $funds,
            'buddhists' => $buddhists,
            'events' => $events,
            'charityActivities' => $charityActivities,
        ]);
    }

    /**
     * Store a newly created donation record and redirect directly to detail.
     */
    public function store(DonationRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $donation = $this->createUseCase->execute($data);

        return redirect()
            ->route('admin.donation.detail', ['code' => $donation->getCode()])
            ->with('toast', [
                'type' => 'success',
                'message' => 'Ghi nhận cúng dường thành công.',
            ]);
    }

    /**
     * Show the detail form for inspecting and modifying donation details.
     */
    public function detail(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $item = DonationDetailViewModel::fromEntity($entity);

            $funds = DonationFund::query()->where('is_active', 1)->orderBy('display_order', 'asc')->get();
            $buddhists = Buddhist::query()->orderBy('full_name', 'asc')->get();
            $events = TempleEvent::query()->where('status', 'published')->orderBy('id', 'desc')->get();
            $charityActivities = CharityActivity::query()->orderBy('id', 'desc')->get();

            return view('pages.admin.donation.show', [
                'item' => $item,
                'donation' => $item,
                'funds' => $funds,
                'buddhists' => $buddhists,
                'events' => $events,
                'charityActivities' => $charityActivities,
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.donation.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy thông tin cúng dường hoặc dữ liệu đã bị xóa.',
            ]);
        }
    }

    /**
     * Update an existing donation record with optimistic concurrency protection.
     * Redirects back to detail view upon completion.
     */
    public function update(DonationRequest $request, string $code): RedirectResponse
    {
        $data = $request->validated();

        try {
            $result = $this->updateUseCase->execute($code, $data);

            if (! $result->isDirty) {
                return redirect()
                    ->route('admin.donation.detail', ['code' => $code])
                    ->with('toast', [
                        'type' => 'info',
                        'message' => 'Không có dữ liệu nào thay đổi.',
                    ]);
            }

            return redirect()
                ->route('admin.donation.detail', ['code' => $code])
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Cập nhật thông tin cúng dường thành công.',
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
                ->route('admin.donation.index')
                ->with('toast', [
                    'type' => 'error',
                    'message' => 'Không tìm thấy thông tin cúng dường hoặc dữ liệu đã bị xóa.',
                ]);
        }
    }

    /**
     * Update donation transaction status via Tabler modal (without browser alert).
     */
    public function updateStatus(Request $request, string $code): RedirectResponse
    {
        $request->validate([
            'status' => ['required', Rule::enum(DonationStatus::class)],
            'version' => 'nullable|integer|min:1',
        ]);

        try {
            $version = $request->filled('version') ? (int) $request->input('version') : null;
            $this->updateStatusUseCase->execute($code, $request->input('status'), null, $version);

            return redirect()
                ->back()
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Cập nhật trạng thái giao dịch cúng dường thành công.',
                ]);
        } catch (ConcurrencyException $e) {
            return redirect()
                ->back()
                ->with('toast', [
                    'type' => 'error',
                    'message' => 'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.',
                ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.donation.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy thông tin cúng dường hoặc dữ liệu đã bị xóa.',
            ]);
        }
    }

    /**
     * Display the confirmation screen for deleting a donation record.
     */
    public function confirmDelete(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $item = DonationDetailViewModel::fromEntity($entity);

            return view('pages.admin.donation.delete', [
                'item' => $item,
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.donation.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy thông tin cúng dường hoặc dữ liệu đã bị xóa.',
            ]);
        }
    }

    /**
     * Soft-delete a donation record.
     */
    public function destroy(string $code): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($code);

            return redirect()
                ->route('admin.donation.index')
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Xóa giao dịch cúng dường thành công.',
                ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.donation.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy thông tin cúng dường hoặc dữ liệu đã bị xóa.',
            ]);
        }
    }

    /**
     * Export a donation transaction receipt to PDF.
     */
    public function exportPdf(string $code)
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $item = DonationDetailViewModel::fromEntity($entity);
            $templeInfo = TempleInfo::query()->first();

            $dateTime = Carbon::now()->format('dmYHis');
            $filename = sprintf('%s_%s.pdf', $item->code, $dateTime);

            return $this->dynamicPdfExportService->renderAndDownload(
                modelCode: 'donations',
                data: [
                    'item' => $item,
                    'templeInfo' => $templeInfo,
                ],
                fallbackView: 'pages.admin.donation.pdf',
                filename: $filename
            );
        } catch (NotFoundException $e) {
            return redirect()->route('admin.donation.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy thông tin cúng dường hoặc dữ liệu đã bị xóa.',
            ]);
        }
    }

    /**
     * Redirect to the dynamic template configuration editor for donations.
     */
    public function editTemplate(): RedirectResponse
    {
        $model = Model::query()
            ->where('code', 'donations')
            ->orWhere('table_name', 'donations')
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
                'message' => 'Vui lòng chọn hoặc khởi tạo mẫu template xuất file cho '.($model->display_name ?? 'Cúng dường').'.',
            ]);
        }

        return redirect()->route('admin.template-export.list');
    }

    /**
     * Ensure at least one default donation fund exists in the database.
     */
    private function ensureDefaultFundExists(): void
    {
        if (DonationFund::query()->count() === 0) {
            DonationFund::create([
                'code' => 'FUND-TAMBAO',
                'fund_name' => 'Quỹ Tam Bảo',
                'description' => 'Quỹ Tam Bảo chung của Chùa Long Khánh',
                'goal_amount' => 0,
                'raised_amount' => 0,
                'is_active' => 1,
                'display_order' => 1,
            ]);
        }
    }
}
