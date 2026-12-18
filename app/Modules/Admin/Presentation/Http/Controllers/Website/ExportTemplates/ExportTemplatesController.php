<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\ExportTemplates;

use App\Helpers\DateTimeHelper;
use App\Models\ExportTemplate;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\ExportTemplates\ExportTemplateRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class ExportTemplatesController extends Controller
{
    use HandlesResourceCrud;

    private const SORT_MAP = [
        'name' => 'name',
        'slug' => 'slug',
        'type' => 'type',
        'isActive' => 'is_active',
        'is_active' => 'is_active',
        'createdAt' => 'created_at',
        'updatedAt' => 'updated_at',
    ];

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, self::SORT_MAP);
        $query = ExportTemplate::query()->with(['creator:id,username', 'updater:id,username']);
        $this->applyLikeSearch($query, $filters['search'], ['name', 'slug', 'type', 'description']);
        $query->orderBy($filters['sort_by'], $filters['sort_dir']);

        $items = $query->paginate($filters['per_page'])
            ->through(fn (ExportTemplate $item): array => $this->formatRecord($item));

        $counts = ExportTemplate::query()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_active = true THEN 1 ELSE 0 END) as active_count')
            ->first();

        return Inertia::render('admin/export-templates/index', [
            'items' => $items,
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => [
                'total' => (int) ($counts?->total ?? 0),
                'active' => (int) ($counts?->active_count ?? 0),
                'inactive' => (int) (($counts?->total ?? 0) - ($counts?->active_count ?? 0)),
            ],
            'urls' => [
                'index' => route('admin.export-templates.index'),
                'create' => route('admin.export-templates.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/export-templates/create', [
            'typeOptions' => $this->buildOptions(ExportTemplateRequest::VALID_TYPES),
            'orientationOptions' => $this->buildOptions(ExportTemplateRequest::VALID_ORIENTATIONS),
            'paperSizeOptions' => $this->buildOptions(ExportTemplateRequest::VALID_PAPER_SIZES),
            'urls' => [
                'index' => route('admin.export-templates.index'),
                'store' => route('admin.export-templates.store'),
            ],
        ]);
    }

    public function store(ExportTemplateRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $adminId = Auth::guard('admin')->id();

            $model = DB::transaction(function () use ($data, $adminId): ExportTemplate {
                $trashed = ExportTemplate::withTrashed()->where('slug', $data['slug'])->whereNotNull('deleted_at')->first();
                $record = $trashed ?? new ExportTemplate;
                if ($trashed !== null) {
                    $trashed->restore();
                } else {
                    $record->created_by = $adminId;
                }
                $record->fill($data);
                $record->updated_by = $adminId;
                $record->save();

                return $record;
            });

            return $this->redirectShowWithFlash('admin.export-templates.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create export template', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = ExportTemplate::query()->with(['creator:id,username', 'updater:id,username'])->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.export-templates.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/export-templates/show', [
            'item' => $this->formatRecord($record),
            'typeOptions' => $this->buildOptions(ExportTemplateRequest::VALID_TYPES),
            'orientationOptions' => $this->buildOptions(ExportTemplateRequest::VALID_ORIENTATIONS),
            'paperSizeOptions' => $this->buildOptions(ExportTemplateRequest::VALID_PAPER_SIZES),
            'urls' => [
                'index' => route('admin.export-templates.index'),
                'update' => route('admin.export-templates.update', ['id' => $id]),
                'deleteConfirmation' => route('admin.export-templates.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = ExportTemplate::query()->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.export-templates.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/export-templates/delete', [
            'item' => $this->formatRecord($record),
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
            $record = ExportTemplate::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.export-templates.index', 'error', trans('admin.messages.notFound'));
            }

            $record->fill($request->validated());
            $flashType = 'info';
            $flashMessage = trans('admin.messages.noChanges');
            if ($record->isDirty()) {
                DB::transaction(static function () use ($record): void {
                    $record->updated_by = Auth::guard('admin')->id();
                    $record->save();
                });
                $flashType = 'success';
                $flashMessage = trans('admin.messages.updated');
            }

            return $this->redirectShowWithFlash('admin.export-templates.show', $id, $flashType, $flashMessage);
        } catch (\Throwable $e) {
            Log::error('Failed to update export template', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = ExportTemplate::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.export-templates.index', 'error', trans('admin.messages.notFound'));
            }

            DB::transaction(static function () use ($record): void {
                $record->forceFill(['updated_by' => Auth::guard('admin')->id()])->save();
                $record->delete();
            });

            return $this->redirectIndexWithFlash('admin.export-templates.index', 'success', trans('admin.messages.deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete export template', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @param  array<int, string>  $values
     * @return list<array{value: string, label: string}>
     */
    private function buildOptions(array $values): array
    {
        return array_map(static fn (string $v): array => ['value' => $v, 'label' => ucfirst($v)], $values);
    }

    /**
     * @return array<string, mixed>
     */
    private function formatRecord(ExportTemplate $record): array
    {
        return [
            'id' => (int) $record->id,
            'name' => $record->name,
            'slug' => $record->slug,
            'type' => $record->type,
            'description' => $record->description,
            'html_content' => $record->html_content,
            'css_content' => $record->css_content,
            'variables' => is_array($record->variables) ? $record->variables : [],
            'orientation' => $record->orientation,
            'paper_size' => $record->paper_size,
            'is_active' => (bool) $record->is_active,
            'created_at' => DateTimeHelper::formatNullableDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($record->updated_at),
            'created_by_name' => $record->creator?->username,
            'updated_by_name' => $record->updater?->username,
            'urls' => [
                'show' => route('admin.export-templates.show', ['id' => $record->id]),
                'deleteConfirmation' => route('admin.export-templates.confirmDelete', ['id' => $record->id]),
            ],
        ];
    }
}
