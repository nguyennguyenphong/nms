<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TemplateExport;

use App\Http\Controllers\Controller;
use App\Models\Model;
use App\Modules\Admin\Application\UseCases\ExportTemplate\CreateExportTemplateUseCase;
use App\Modules\Admin\Application\UseCases\ExportTemplate\DeleteExportTemplateUseCase;
use App\Modules\Admin\Application\UseCases\ExportTemplate\GetAllExportTemplateUseCase;
use App\Modules\Admin\Application\UseCases\ExportTemplate\GetExportTemplateDetailUseCase;
use App\Modules\Admin\Application\UseCases\ExportTemplate\UpdateExportTemplateUseCase;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\ExportTemplate\ExportTemplateRequest;
use App\Modules\Admin\Presentation\ViewModels\ExportTemplate\ExportTemplateViewModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TemplateExportController extends Controller
{
    protected CreateExportTemplateUseCase $createUseCase;

    protected GetAllExportTemplateUseCase $getAllUseCase;

    protected GetExportTemplateDetailUseCase $getDetailUseCase;

    protected UpdateExportTemplateUseCase $updateUseCase;

    protected DeleteExportTemplateUseCase $deleteUseCase;

    public function __construct(
        CreateExportTemplateUseCase $createUseCase,
        GetAllExportTemplateUseCase $getAllUseCase,
        GetExportTemplateDetailUseCase $getDetailUseCase,
        UpdateExportTemplateUseCase $updateUseCase,
        DeleteExportTemplateUseCase $deleteUseCase
    ) {
        $this->createUseCase = $createUseCase;
        $this->getAllUseCase = $getAllUseCase;
        $this->getDetailUseCase = $getDetailUseCase;
        $this->updateUseCase = $updateUseCase;
        $this->deleteUseCase = $deleteUseCase;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'type', 'sort_by', 'sort_dir', 'per_page']);

        $paginator = $this->getAllUseCase->execute($filters);
        $paginator->through(fn ($entity) => ExportTemplateViewModel::fromEntity($entity));

        $totalTemplates = $this->getAllUseCase->getService()->getTotalTemplates();
        $totalDeletedData = $this->getAllUseCase->getService()->getTotalDeletedData();
        $totalHiddenData = $this->getAllUseCase->getService()->getTotalHiddenData();

        return view('pages.admin.template-export.index', [
            'exportTemplates' => $paginator,
            'totalTemplates' => $totalTemplates,
            'totalDeletedData' => $totalDeletedData,
            'totalHiddenData' => $totalHiddenData,
            'currentTime' => now()->toDateTimeString(),
        ]);
    }

    public function create()
    {
        $models = Model::active()->orderBy('code')->get();

        return view('pages.admin.template-export.create', [
            'models' => $models,
        ]);
    }

    public function store(ExportTemplateRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->createUseCase->execute($data);

        return redirect()->route('admin.template-export.list')->with('toast', [
            'type' => 'success',
            'message' => 'Tạo mẫu xuất bản thành công!',
        ]);
    }

    public function show(string $code)
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $viewModel = ExportTemplateViewModel::fromEntity($entity);
            $models = Model::active()->orderBy('code')->get();

            return view('pages.admin.template-export.show', [
                'exportTemplate' => $viewModel,
                'models' => $models,
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.template-export.list')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy mẫu xuất bản hoặc mẫu đã bị xóa.',
            ]);
        }
    }

    public function update(ExportTemplateRequest $request, string $code): RedirectResponse
    {
        try {
            $data = $request->validated();
            $result = $this->updateUseCase->execute($code, $data);

            if (! $result->isDirty) {
                return redirect()->back()->with('toast', [
                    'type' => 'info',
                    'message' => 'Không có dữ liệu nào thay đổi.',
                ]);
            }

            return redirect()->back()->with('toast', [
                'type' => 'success',
                'message' => 'Cập nhật mẫu xuất bản thành công!',
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.template-export.list')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy mẫu xuất bản hoặc mẫu đã bị xóa.',
            ]);
        }
    }

    public function confirmDelete(string $code)
    {
        try {
            $entity = $this->getDetailUseCase->execute($code);
            $viewModel = ExportTemplateViewModel::fromEntity($entity);

            return view('pages.admin.template-export.delete', [
                'exportTemplate' => $viewModel,
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.template-export.list')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy mẫu xuất bản hoặc mẫu đã bị xóa.',
            ]);
        }
    }

    public function destroy(string $code): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($code);

            return redirect()->route('admin.template-export.list')->with('toast', [
                'type' => 'success',
                'message' => 'Xóa mẫu xuất bản thành công!',
            ]);
        } catch (NotFoundException $e) {
            return redirect()->route('admin.template-export.list')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy mẫu xuất bản hoặc mẫu đã bị xóa.',
            ]);
        }
    }
}
