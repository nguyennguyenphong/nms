<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TemplateExport;

use App\Models\Model;
use App\Modules\Admin\Application\UseCases\ExportTemplate\CreateExportTemplateUseCase;
use App\Modules\Admin\Application\UseCases\ExportTemplate\DeleteExportTemplateUseCase;
use App\Modules\Admin\Application\UseCases\ExportTemplate\GetAllExportTemplateUseCase;
use App\Modules\Admin\Application\UseCases\ExportTemplate\GetExportTemplateDetailUseCase;
use App\Modules\Admin\Application\UseCases\ExportTemplate\UpdateExportTemplateUseCase;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Requests\ExportTemplate\ExportTemplateRequest;
use App\Modules\Admin\Presentation\ViewModels\ExportTemplate\ExportTemplateViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TemplateExportController extends Controller
{
    public function __construct(
        protected readonly CreateExportTemplateUseCase $createUseCase,
        protected readonly GetAllExportTemplateUseCase $getAllUseCase,
        protected readonly GetExportTemplateDetailUseCase $getDetailUseCase,
        protected readonly UpdateExportTemplateUseCase $updateUseCase,
        protected readonly DeleteExportTemplateUseCase $deleteUseCase,
    ) {}

    public function index(Request $request): View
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

    public function create(): View
    {
        $models = Model::active()->orderBy('id')->get();

        return view('pages.admin.template-export.create', [
            'models' => $models,
        ]);
    }

    public function store(ExportTemplateRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->createUseCase->execute($data);

        return redirect()->route('admin.export-templates.index')->with('toast', [
            'type' => 'success',
            'message' => 'Tạo mẫu xuất bản thành công!',
        ]);
    }

    public function show(int $id): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);
            $viewModel = ExportTemplateViewModel::fromEntity($entity);
            $models = Model::active()->orderBy('id')->get();

            return view('pages.admin.template-export.show', [
                'exportTemplate' => $viewModel,
                'models' => $models,
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.export-templates.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy mẫu xuất bản hoặc mẫu đã bị xóa.',
            ]);
        }
    }

    public function update(ExportTemplateRequest $request, int $id): RedirectResponse
    {
        try {
            $data = $request->validated();
            $result = $this->updateUseCase->execute($id, $data);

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
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.export-templates.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy mẫu xuất bản hoặc mẫu đã bị xóa.',
            ]);
        }
    }

    public function confirmDelete(int $id): View|RedirectResponse
    {
        try {
            $entity = $this->getDetailUseCase->execute($id);
            $viewModel = ExportTemplateViewModel::fromEntity($entity);

            return view('pages.admin.template-export.delete', [
                'exportTemplate' => $viewModel,
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.export-templates.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy mẫu xuất bản hoặc mẫu đã bị xóa.',
            ]);
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->deleteUseCase->execute($id);

            return redirect()->route('admin.export-templates.index')->with('toast', [
                'type' => 'success',
                'message' => 'Xóa mẫu xuất bản thành công!',
            ]);
        } catch (NotFoundException $exception) {
            return redirect()->route('admin.export-templates.index')->with('toast', [
                'type' => 'error',
                'message' => 'Không tìm thấy mẫu xuất bản hoặc mẫu đã bị xóa.',
            ]);
        }
    }
}
