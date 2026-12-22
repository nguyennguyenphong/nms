<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\ExportTemplates;

use App\Modules\Admin\Application\Services\ExportTemplate\ExportTemplateManagementService;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\ExportTemplates\ExportTemplateRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class ExportTemplatesController extends Controller
{
    use HandlesResourceCrud;

    public function __construct(
        private readonly ExportTemplateManagementService $service,
    ) {}

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, ExportTemplateManagementService::SORT_MAP);

        return Inertia::render('admin/export-templates/index', [
            'items' => $this->service->paginate($filters),
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => $this->service->getStats(),
            'urls' => [
                'index' => route('admin.export-templates.index'),
                'create' => route('admin.export-templates.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/export-templates/create', [
            'typeOptions' => $this->buildTypeOptions(),
            'orientationOptions' => $this->buildOrientationOptions(),
            'paperSizeOptions' => $this->buildPaperSizeOptions(),
            'modelOptions' => $this->service->getModelOptions(),
            'urls' => [
                'index' => route('admin.export-templates.index'),
                'store' => route('admin.export-templates.store'),
            ],
        ]);
    }

    public function store(ExportTemplateRequest $request): RedirectResponse
    {
        try {
            $model = $this->service->createTemplate($request->validated(), Auth::guard('admin')->id());

            return $this->redirectShowWithFlash('admin.export-templates.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create export template', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = $this->service->findById($id);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.export-templates.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/export-templates/show', [
            'item' => $this->service->formatRecord($record),
            'typeOptions' => $this->buildTypeOptions(),
            'orientationOptions' => $this->buildOrientationOptions(),
            'paperSizeOptions' => $this->buildPaperSizeOptions(),
            'modelOptions' => $this->service->getModelOptions(),
            'urls' => [
                'index' => route('admin.export-templates.index'),
                'update' => route('admin.export-templates.update', ['id' => $id]),
                'deleteConfirmation' => route('admin.export-templates.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = $this->service->findById($id);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.export-templates.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/export-templates/delete', [
            'item' => $this->service->formatRecord($record),
            'urls' => [
                'index' => route('admin.export-templates.index'),
                'show' => route('admin.export-templates.show', ['id' => $id]),
                'delete' => route('admin.export-templates.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function update(ExportTemplateRequest $request, int $id): RedirectResponse
    {
        try {
            $record = $this->service->findById($id);
            if ($record === null) {
                $response = $this->redirectIndexWithFlash('admin.export-templates.index', 'error', trans('admin.messages.notFound'));
            } else {
                $changed = $this->service->updateTemplate($record, $request->validated(), Auth::guard('admin')->id());
                $type = $changed ? 'success' : 'info';
                $message = $changed ? trans('admin.messages.updated') : trans('admin.messages.noChanges');
                $response = $this->redirectShowWithFlash('admin.export-templates.show', $id, $type, $message);
            }

            return $response;
        } catch (\Throwable $e) {
            Log::error('Failed to update export template', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = $this->service->findById($id);
            if ($record === null) {
                $response = $this->redirectIndexWithFlash('admin.export-templates.index', 'error', trans('admin.messages.notFound'));
            } else {
                $this->service->deleteTemplate($record, Auth::guard('admin')->id());
                $response = $this->redirectIndexWithFlash('admin.export-templates.index', 'success', trans('admin.messages.deleted'));
            }

            return $response;
        } catch (\Throwable $e) {
            Log::error('Failed to delete export template', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    private function buildTypeOptions(): array
    {
        return array_map(static fn (string $value): array => [
            'value' => $value,
            'label' => trans('admin.exportTemplates.types.'.$value),
        ], ExportTemplateRequest::VALID_TYPES);
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    private function buildOrientationOptions(): array
    {
        return array_map(static fn (string $value): array => [
            'value' => $value,
            'label' => trans('admin.exportTemplates.orientations.'.$value),
        ], ExportTemplateRequest::VALID_ORIENTATIONS);
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    private function buildPaperSizeOptions(): array
    {
        return array_map(static fn (string $value): array => [
            'value' => $value,
            'label' => $value,
        ], ExportTemplateRequest::VALID_PAPER_SIZES);
    }
}
