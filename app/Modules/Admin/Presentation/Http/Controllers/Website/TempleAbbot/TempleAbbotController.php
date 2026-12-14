<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleAbbot;

use App\Models\ExportTemplate;
use App\Models\Model;
use App\Models\Monastic;
use App\Models\TempleInfo;
use App\Modules\Admin\Application\Services\ExportTemplate\DynamicPdfExportService;
use App\Modules\Admin\Application\UseCases\TempleAbbot\CreateTempleAbbotUseCase;
use App\Modules\Admin\Application\UseCases\TempleAbbot\DeleteTempleAbbotUseCase;
use App\Modules\Admin\Application\UseCases\TempleAbbot\GetAllTempleAbbotUseCase;
use App\Modules\Admin\Application\UseCases\TempleAbbot\GetTempleAbbotDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleAbbot\GetTotalBiographyUseCase;
use App\Modules\Admin\Application\UseCases\TempleAbbot\GetTotalDeletedDataUseCase;
use App\Modules\Admin\Application\UseCases\TempleAbbot\GetTotalHiddenDataUseCase;
use App\Modules\Admin\Application\UseCases\TempleAbbot\UpdateTempleAbbotUseCase;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\TempleAbbot\TempleAbbotRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleAbbot\TempleAbbotViewModel;
use App\Modules\Common\Infrastructure\Support\MediaStorage;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TempleAbbotController extends Controller
{
    public function __construct(
        private readonly CreateTempleAbbotUseCase $createTempleAbbotUseCase,
        private readonly GetAllTempleAbbotUseCase $getAllTempleAbbotUseCase,
        private readonly GetTempleAbbotDetailUseCase $getTempleAbbotDetailUseCase,
        private readonly UpdateTempleAbbotUseCase $updateTempleAbbotUseCase,
        private readonly DeleteTempleAbbotUseCase $deleteTempleAbbotUseCase,
        private readonly GetTotalBiographyUseCase $getTotalBiographyUseCase,
        private readonly GetTotalDeletedDataUseCase $getTotalDeletedDataUseCase,
        private readonly GetTotalHiddenDataUseCase $getTotalHiddenDataUseCase,
        private readonly DynamicPdfExportService $dynamicPdfExportService,
    ) {}

    public function index(Request $request): View
    {
        $filters = [
            'search' => $request->query('search'),
            'sort_by' => $request->query('sort_by', 'display_order'),
            'sort_dir' => $request->query('sort_dir', 'asc'),
            'per_page' => $request->query('per_page', 10),
        ];

        $paginator = $this->getAllTempleAbbotUseCase->execute($filters);
        $paginator->through(fn ($entity) => TempleAbbotViewModel::fromEntity($entity));

        $currentTime = Carbon::now()->format('d-m-Y H:i');

        $totalBiography = $this->getTotalBiographyUseCase->execute();
        $totalDeletedData = $this->getTotalDeletedDataUseCase->execute();
        $totalHiddenData = $this->getTotalHiddenDataUseCase->execute();

        return view('pages.admin.temple-abbot.index', [
            'templeAbbots' => $paginator,
            'currentTime' => $currentTime,
            'totalBiography' => $totalBiography,
            'totalDeletedData' => $totalDeletedData,
            'totalHiddenData' => $totalHiddenData,
        ]);
    }

    public function create(): View
    {
        $monastics = Monastic::query()->where('is_published', true)->get();

        return view('pages.admin.temple-abbot.create', [
            'monastics' => $monastics,
        ]);
    }

    public function edit(int $id): View|RedirectResponse
    {
        try {
            $entity = $this->getTempleAbbotDetailUseCase->execute($id);
            $viewModel = TempleAbbotViewModel::fromEntity($entity);
            $monastics = Monastic::query()->where('is_published', true)->get();

            return view('pages.admin.temple-abbot.edit', [
                'templeAbbot' => $viewModel,
                'monastics' => $monastics,
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.temple-abbot.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy tiểu sử trụ trì hoặc hồ sơ đã bị xóa.',
            ]);
        }
    }

    public function update(TempleAbbotRequest $request, int $id): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            $path = MediaStorage::store($request->file('avatar'), 'temp');
            $data['avatar'] = $path;
        }

        try {
            $result = $this->updateTempleAbbotUseCase->execute($id, $data);

            $response = ! $result->isDirty
                ? redirect()
                    ->route('admin.temple-abbot.edit', ['id' => $id])
                    ->with('toast', [
                        'type' => 'info',
                        'message' => 'Không có dữ liệu nào thay đổi.',
                    ])
                : redirect()
                    ->route('admin.temple-abbot.edit', ['id' => $id])
                    ->with('toast', [
                        'type' => 'success',
                        'message' => 'Cập nhật tiểu sử thành công.',
                    ]);
        } catch (ConcurrencyException $exception) {
            $response = redirect()
                ->back()
                ->withInput()
                ->with('toast', [
                    'type' => 'error',
                    'message' => 'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.',
                ]);
        } catch (NotFoundException $exception) {
            $response = redirect()
                ->route('admin.temple-abbot.index')
                ->with('toast', [
                    'type' => 'error',
                    'message' => 'Không tìm thấy tiểu sử trụ trì hoặc hồ sơ đã bị xóa.',
                ]);
        }

        return $response;
    }

    public function store(TempleAbbotRequest $storeTempleAbbotRequest): RedirectResponse
    {
        $data = $storeTempleAbbotRequest->validated();

        if ($storeTempleAbbotRequest->hasFile('avatar')) {
            $path = MediaStorage::store($storeTempleAbbotRequest->file('avatar'), 'temp');
            $data['avatar'] = $path;
        }

        $templeAbbot = $this->createTempleAbbotUseCase->execute($data);

        return redirect()
            ->route('admin.temple-abbot.edit', ['id' => $templeAbbot->getId()])
            ->with('toast', [
                'type' => 'success',
                'message' => 'Tạo tiểu sử thành công.',
            ]);
    }

    public function confirmDelete(int $id): View|RedirectResponse
    {
        try {
            $entity = $this->getTempleAbbotDetailUseCase->execute($id);
            $viewModel = TempleAbbotViewModel::fromEntity($entity);

            return view('pages.admin.temple-abbot.delete', [
                'templeAbbot' => $viewModel,
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.temple-abbot.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy tiểu sử trụ trì hoặc hồ sơ đã bị xóa.',
            ]);
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteTempleAbbotUseCase->execute($id);

            return redirect()
                ->route('admin.temple-abbot.index')->with('toast', [
                    'type' => 'success',
                    'message' => 'Xóa tiểu sử thành công.',
                ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.temple-abbot.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy tiểu sử trụ trì hoặc hồ sơ đã bị xóa.',
            ]);
        }
    }

    public function exportPdf(int $id)
    {
        try {
            $entity = $this->getTempleAbbotDetailUseCase->execute($id);
            $viewModel = TempleAbbotViewModel::fromEntity($entity);

            $templeInfo = TempleInfo::query()->first();

            $dateTime = Carbon::now()->format('dmYHis');
            $filename = sprintf('%s_%s.pdf', $viewModel->id, $dateTime);

            return $this->dynamicPdfExportService->renderAndDownload(
                modelCode: 'temple_abbots',
                data: [
                    'item' => $viewModel,
                    'templeInfo' => $templeInfo,
                ],
                fallbackView: 'pages.admin.temple-abbot.pdf',
                filename: $filename
            );
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.temple-abbot.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy tiểu sử trụ trì hoặc hồ sơ đã bị xóa.',
            ]);
        }
    }

    public function editTemplate(): RedirectResponse
    {
        $model = Model::query()
            ->where('id', 'temple_abbots')
            ->orWhere('table_name', 'temple_abbots')
            ->first();

        if ($model) {
            $template = ExportTemplate::query()
                ->where('model_id', $model->id)
                ->where('is_active', true)
                ->first();

            if ($template) {
                return redirect()->route('admin.template-export.show', $template->id);
            }

            return redirect()->route('admin.template-export.list', ['model_id' => $model->id])->with('toast', [
                'type' => 'info',
                'message' => 'Vui lòng chọn hoặc khởi tạo mẫu template xuất file cho '.($model->display_name ?? 'Tiểu sử trụ trì').'.',
            ]);
        }

        return redirect()->route('admin.template-export.list');
    }
}
