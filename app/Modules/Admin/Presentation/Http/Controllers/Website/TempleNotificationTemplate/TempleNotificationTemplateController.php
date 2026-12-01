<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNotificationTemplate;

use App\Http\Controllers\Controller;
use App\Models\TempleNotificationCampaign;
use App\Models\TempleNotificationTemplate as TempleNotificationTemplateModel;
use App\Modules\Admin\Application\Services\TempleNotificationTemplate\TempleNotificationTemplateDataTableService;
use App\Modules\Admin\Application\Services\TempleNotificationTemplate\TempleNotificationTemplateService;
use App\Modules\Admin\Application\UseCases\TempleNotificationTemplate\CreateTempleNotificationTemplateUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationTemplate\DeleteTempleNotificationTemplateUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationTemplate\GetAllTempleNotificationTemplateUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationTemplate\GetTempleNotificationTemplateDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationTemplate\UpdateTempleNotificationTemplateUseCase;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleNotificationTemplate\TempleNotificationTemplateRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleNotificationTemplate\TempleNotificationTemplateViewModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TempleNotificationTemplateController extends Controller
{
    public function __construct(
        private readonly CreateTempleNotificationTemplateUseCase $createUseCase,
        private readonly GetAllTempleNotificationTemplateUseCase $getAllUseCase,
        private readonly GetTempleNotificationTemplateDetailUseCase $getDetailUseCase,
        private readonly UpdateTempleNotificationTemplateUseCase $updateUseCase,
        private readonly DeleteTempleNotificationTemplateUseCase $deleteUseCase,
        private readonly TempleNotificationTemplateDataTableService $dataTableService,
        private readonly TempleNotificationTemplateService $service,
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax() || $request->wantsJson() || $request->query('format') === 'json') {
            return response()->json($this->dataTableService->handle($request));
        }

        $filters = $this->filters($request);
        $items = $this->getAllUseCase->execute($filters)
            ->through(fn ($entity) => TempleNotificationTemplateViewModel::fromEntity($entity));
        $currentTime = current_datetime();

        return view('pages.admin.temple-notification-template.index', [
            'items' => $items,
            'templates' => $items,
            'templeNotificationTemplates' => $items,
            'filters' => $filters,
            'currentTime' => $currentTime,
            'totalTemplates' => $this->service->getTotalTemplates(),
            'totalInactiveTemplates' => $this->service->getTotalInactiveTemplates(),
            'totalDeletedTemplates' => $this->service->getTotalDeletedTemplates(),
        ]);
    }

    public function create(): View
    {
        $usedChannels = TempleNotificationTemplateModel::query()
            ->pluck('channel')
            ->unique()
            ->values()
            ->toArray();

        return view('pages.admin.temple-notification-template.create', [
            'usedChannels' => $usedChannels,
        ]);
    }

    public function store(TempleNotificationTemplateRequest $request): RedirectResponse
    {
        try {
            $entity = $this->createUseCase->execute($request->validated());

            return redirect()
                ->route('admin.temple-notification-template.detail', $entity->getCode())
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Tạo mẫu thông báo thành công.',
                ]);
        } catch (\Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('toast', [
                    'type' => 'error',
                    'message' => 'Không thể tạo mẫu thông báo. Vui lòng thử lại.',
                ]);
        }
    }

    public function detail(string $code): View|RedirectResponse
    {
        try {
            $item = TempleNotificationTemplateViewModel::fromEntity($this->getDetailUseCase->execute($code));

            $usedChannels = TempleNotificationTemplateModel::query()
                ->where('code', '!=', $code)
                ->pluck('channel')
                ->unique()
                ->values()
                ->toArray();

            return view('pages.admin.temple-notification-template.show', [
                'item' => $item,
                'template' => $item,
                'templeNotificationTemplate' => $item,
                'usedChannels' => $usedChannels,
            ]);
        } catch (NotFoundException) {
            return redirect()->route('admin.temple-notification-template.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy mẫu thông báo hoặc mẫu đã bị xóa.',
            ]);
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()->route('admin.temple-notification-template.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không thể tải thông tin mẫu thông báo.',
            ]);
        }
    }

    public function update(TempleNotificationTemplateRequest $request, string $code): RedirectResponse
    {
        try {
            $result = $this->updateUseCase->execute($code, $request->validated());

            if (! $result->isDirty) {
                return redirect()
                    ->route('admin.temple-notification-template.detail', $code)
                    ->with('toast', [
                        'type' => 'info',
                        'message' => 'Không có dữ liệu nào thay đổi.',
                    ]);
            }

            return redirect()
                ->route('admin.temple-notification-template.detail', $code)
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Cập nhật mẫu thông báo thành công.',
                ]);
        } catch (NotFoundException) {
            return redirect()->route('admin.temple-notification-template.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy mẫu thông báo hoặc mẫu đã bị xóa.',
            ]);
        } catch (\Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('toast', [
                    'type' => 'error',
                    'message' => 'Không thể cập nhật mẫu thông báo. Vui lòng thử lại.',
                ]);
        }
    }

    /**
     * Show deletion confirmation screen for the specified template.
     */
    public function confirmDelete(string $code): View|RedirectResponse
    {
        try {
            $item = TempleNotificationTemplateViewModel::fromEntity($this->getDetailUseCase->execute($code));
            $campaignCount = TempleNotificationCampaign::withTrashed()
                ->where('template_id', $item->id)
                ->count();
            $campaigns = TempleNotificationCampaign::query()
                ->where('template_id', $item->id)
                ->orderByDesc('id')
                ->limit(10)
                ->get(['id', 'code', 'title']);

            return view('pages.admin.temple-notification-template.delete', [
                'item' => $item,
                'template' => $item,
                'templeNotificationTemplate' => $item,
                'campaignCount' => $campaignCount,
                'campaigns' => $campaigns,
            ]);
        } catch (NotFoundException) {
            return redirect()->route('admin.temple-notification-template.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy mẫu thông báo hoặc mẫu đã bị xóa.',
            ]);
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()->route('admin.temple-notification-template.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không thể tải thông tin xác nhận xóa mẫu.',
            ]);
        }
    }

    public function destroy(string $code): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($code);

            return redirect()->route('admin.temple-notification-template.index')->with('toast', [
                'type' => 'success',
                'message' => 'Đã chuyển mẫu thông báo vào thùng rác.',
            ]);
        } catch (NotFoundException) {
            return redirect()->route('admin.temple-notification-template.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy mẫu thông báo hoặc mẫu đã bị xóa.',
            ]);
        } catch (\Throwable $exception) {
            report($exception);

            return back()->with('toast', [
                'type' => 'error',
                'message' => 'Không thể xóa mẫu thông báo. Vui lòng thử lại.',
            ]);
        }
    }

    /**
     * Normalize supported list filters from the request query.
     *
     * @return array<string, mixed>
     */
    private function filters(Request $request): array
    {
        $perPage = (int) $request->query('per_page', 10);

        return [
            'search' => trim((string) $request->query('search', '')),
            'channel' => $request->query('channel'),
            'is_active' => $request->query('is_active'),
            'sort_by' => $request->query('sort_by', 'id'),
            'sort_dir' => $request->query('sort_dir', 'desc'),
            'per_page' => $perPage > 0 && $perPage <= 200 ? $perPage : 10,
            'page' => max(1, (int) $request->query('page', 1)),
        ];
    }
}
