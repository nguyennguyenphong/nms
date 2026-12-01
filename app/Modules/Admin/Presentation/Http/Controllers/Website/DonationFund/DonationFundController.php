<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\DonationFund;

use App\Modules\Admin\Application\UseCases\DonationFund\CreateDonationFundUseCase;
use App\Modules\Admin\Application\UseCases\DonationFund\DeleteDonationFundUseCase;
use App\Modules\Admin\Application\UseCases\DonationFund\GetAllDonationFundUseCase;
use App\Modules\Admin\Application\UseCases\DonationFund\GetDonationFundDetailUseCase;
use App\Modules\Admin\Application\UseCases\DonationFund\GetTotalDeletedFundsUseCase;
use App\Modules\Admin\Application\UseCases\DonationFund\GetTotalFundsUseCase;
use App\Modules\Admin\Application\UseCases\DonationFund\GetTotalHiddenFundsUseCase;
use App\Modules\Admin\Application\UseCases\DonationFund\UpdateDonationFundUseCase;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\DonationFund\DonationFundRequest;
use App\Modules\Admin\Presentation\ViewModels\DonationFund\DonationFundViewModel;
use App\Modules\Admin\Application\Services\DonationFund\DonationFundDataTableService;
use App\Modules\Admin\Application\Services\DonationFund\DonationFundService;
use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\DonationFund as DonationFundModel;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Administrative Controller for managing Donation Funds.
 */
class DonationFundController extends Controller
{
    /**
     * Create a new DonationFundController instance.
     */
    public function __construct(
        private readonly CreateDonationFundUseCase $createUseCase,
        private readonly GetAllDonationFundUseCase $getAllUseCase,
        private readonly GetDonationFundDetailUseCase $getDetailUseCase,
        private readonly UpdateDonationFundUseCase $updateUseCase,
        private readonly DeleteDonationFundUseCase $deleteUseCase,
        private readonly GetTotalFundsUseCase $getTotalFundsUseCase,
        private readonly GetTotalDeletedFundsUseCase $getTotalDeletedFundsUseCase,
        private readonly GetTotalHiddenFundsUseCase $getTotalHiddenFundsUseCase,
        private readonly DonationFundService $service,
        private readonly DonationFundDataTableService $dataTableService,
    ) {}

    /**
     * Display a listing of donation funds with pagination and metrics.
     * Supports Ajax/JSON response for Datatables serverSide mode.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json') {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = [
            'search' => $request->query('search'),
            'sort_by' => $request->query('sort_by', 'display_order'),
            'sort_dir' => $request->query('sort_dir', 'asc'),
            'per_page' => (int) $request->query('per_page', 10),
            'page' => (int) $request->query('page', 1),
        ];

        $paginator = $this->getAllUseCase->execute($filters);

        $items = $paginator->through(
            fn ($entity) => DonationFundViewModel::fromEntity($entity)
        );

        $totalCategories = $this->service->getTotalFunds();
        $totalActive = $this->service->getActiveFunds();
        $totalHidden = $this->service->getHiddenFunds();
        $totalDeletedFunds = $this->service->getTotalDeletedFunds();
        $currentTime = current_datetime();

        return view('pages.admin.donation-fund.index', [
            'items' => $items,
            'funds' => $items,
            'donationFunds' => $items,
            'categories' => $items,
            'totalCategories' => $totalCategories,
            'totalFunds' => $totalCategories,
            'totalActive' => $totalActive,
            'totalHidden' => $totalHidden,
            'totalHiddenData' => $totalHidden,
            'totalDeletedData' => $totalDeletedFunds,
            'totalDeletedFunds' => $totalDeletedFunds,
            'currentTime' => $currentTime,
        ]);
    }

    /**
     * Show form for creating a new donation fund.
     */
    public function create(): View
    {
        return view('pages.admin.donation-fund.create');
    }

    /**
     * Store a newly created donation fund in storage.
     */
    public function store(DonationFundRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $created = $this->createUseCase->execute($data);

            return redirect()
                ->route('admin.donation-fund.detail', $created->getCode())
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Tạo mới danh mục quỹ cúng dường thành công.',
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
                    'message' => 'Đã xảy ra lỗi khi tạo danh mục quỹ: '.$e->getMessage(),
                ]);
        }
    }

    /**
     * Display detailed information and edit form for a donation fund.
     */
    public function detail(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $item = DonationFundViewModel::fromEntity($entity);

            $model = DonationFundModel::where('code', $code)->first();
            $donations = $model
                ? Donation::where('fund_id', $model->id)->orderBy('id', 'desc')->paginate(10)
                : collect();

            return view('pages.admin.donation-fund.show', [
                'item' => $item,
                'donationFund' => $item,
                'fund' => $item,
                'donations' => $donations,
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.donation-fund.index')->with('toast', [
                'type' => 'danger',
                'message' => 'Không tìm thấy danh mục quỹ cúng dường hoặc hồ sơ đã bị xóa.',
            ]);
        } catch (\Throwable $e) {
            return redirect()->route('admin.donation-fund.index')->with('toast', [
                'type' => 'danger',
                'message' => 'Không thể tải thông tin danh mục quỹ cúng dường.',
            ]);
        }
    }

    /**
     * Update the specified donation fund in storage with optimistic locking.
     */
    public function update(DonationFundRequest $request, string $code): RedirectResponse
    {
        try {
            $data = $request->validated();
            $result = $this->updateUseCase->execute($code, $data);

            if (! $result->isDirty) {
                return redirect()
                    ->route('admin.donation-fund.detail', $code)
                    ->with('toast', [
                        'type' => 'info',
                        'message' => 'Không có dữ liệu nào thay đổi.',
                    ]);
            }

            return redirect()
                ->route('admin.donation-fund.detail', $code)
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Cập nhật danh mục quỹ cúng dường thành công.',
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
                ->route('admin.donation-fund.index')
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Không tìm thấy danh mục quỹ cúng dường hoặc hồ sơ đã bị xóa.',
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
     * Display confirm delete page displaying fund details and associated donations.
     */
    public function confirmDelete(string $code): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $item = DonationFundViewModel::fromEntity($entity);

            $model = DonationFundModel::where('code', $code)->with('donations')->first();
            $donations = $model ? $model->donations : collect();

            return view('pages.admin.donation-fund.delete', [
                'item' => $item,
                'category' => $item,
                'donationFund' => $item,
                'donations' => $donations,
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.donation-fund.index')->with('toast', [
                'type' => 'danger',
                'message' => 'Không tìm thấy danh mục quỹ cúng dường.',
            ]);
        } catch (\Throwable $e) {
            return redirect()->route('admin.donation-fund.index')->with('toast', [
                'type' => 'danger',
                'message' => 'Không thể tải thông tin xóa danh mục quỹ.',
            ]);
        }
    }

    /**
     * Remove the specified donation fund from storage.
     */
    public function destroy(string $code): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($code);

            return redirect()
                ->route('admin.donation-fund.index')
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Xóa danh mục quỹ cúng dường thành công.',
                ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.donation-fund.index')->with('toast', [
                'type' => 'danger',
                'message' => 'Không tìm thấy danh mục quỹ cúng dường hoặc hồ sơ đã bị xóa.',
            ]);
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->with('toast', [
                    'type' => 'danger',
                    'message' => 'Đã xảy ra lỗi khi xóa danh mục quỹ: '.$e->getMessage(),
                ]);
        }
    }
}
