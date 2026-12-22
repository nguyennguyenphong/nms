<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\ExportTemplate;

use App\Helpers\DateTimeHelper;
use App\Models\ExportTemplate;
use App\Models\Model as SystemModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ExportTemplateManagementService
{
    public const SORT_MAP = [
        'name' => 'name',
        'slug' => 'slug',
        'type' => 'type',
        'isActive' => 'is_active',
        'is_active' => 'is_active',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    /**
     * @param  array{search: ?string, sort_by: string, sort_dir: string, per_page: int}  $filters
     */
    public function paginate(array $filters): LengthAwarePaginator
    {
        $query = ExportTemplate::query()->with(['creator:id,username', 'updater:id,username']);
        $this->applySearch($query, $filters['search']);
        $query->orderBy($filters['sort_by'], $filters['sort_dir'])->orderBy('id');

        return $query->paginate($filters['per_page'])
            ->through(fn (ExportTemplate $item): array => $this->formatRecord($item));
    }

    /**
     * @return array{total: int, active: int, inactive: int}
     */
    public function getStats(): array
    {
        $counts = ExportTemplate::query()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_active = true THEN 1 ELSE 0 END) as active_count')
            ->first();

        $total = (int) ($counts?->total ?? 0);
        $active = (int) ($counts?->active_count ?? 0);

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => max(0, $total - $active),
        ];
    }

    public function findById(int $id): ?ExportTemplate
    {
        return ExportTemplate::query()
            ->with(['creator:id,username', 'updater:id,username'])
            ->whereKey($id)
            ->first();
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    public function getModelOptions(): array
    {
        $options = [];

        if (Schema::hasTable('models')) {
            $options = SystemModel::query()
                ->where('is_active', true)
                ->orderBy('model_name')
                ->get(['model_name', 'table_name', 'display_name'])
                ->map(static fn (SystemModel $model): array => [
                    'value' => $model->model_name,
                    'label' => trim(($model->display_name ?: $model->table_name).' ('.$model->model_name.')'),
                ])
                ->all();
        }

        if ($options !== []) {
            return $options;
        }

        $files = glob(app_path('Models/*.php')) ?: [];
        sort($files);

        return array_map(static function (string $file): array {
            $className = 'App\\Models\\'.basename($file, '.php');

            return [
                'value' => $className,
                'label' => basename($file, '.php').' ('.$className.')',
            ];
        }, $files);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createTemplate(array $data, ?int $adminId): ExportTemplate
    {
        $payload = $this->filterPersistedColumns($data);

        return DB::transaction(static function () use ($payload, $adminId): ExportTemplate {
            $trashed = ! empty($payload['slug'])
                ? ExportTemplate::withTrashed()
                    ->where('slug', $payload['slug'])
                    ->whereNotNull('deleted_at')
                    ->first()
                : null;

            $record = $trashed ?? new ExportTemplate;
            if ($trashed !== null) {
                $trashed->restore();
            } else {
                $record->created_by = $adminId;
            }

            $record->fill($payload);
            $record->updated_by = $adminId;
            $record->save();

            return $record;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateTemplate(ExportTemplate $record, array $data, ?int $adminId): bool
    {
        $payload = $this->filterPersistedColumns($data);

        if (empty($payload['slug'])) {
            $payload['slug'] = $record->name !== ($payload['name'] ?? '')
                ? null
                : $record->slug;
        }

        $record->fill($payload);
        $changed = $record->isDirty();

        if ($changed) {
            DB::transaction(static function () use ($record, $adminId): void {
                $record->updated_by = $adminId;
                $record->save();
            });
        }

        return $changed;
    }

    public function deleteTemplate(ExportTemplate $record, ?int $adminId): void
    {
        DB::transaction(static function () use ($record, $adminId): void {
            $record->forceFill(['updated_by' => $adminId])->save();
            $record->delete();
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function formatRecord(ExportTemplate $record): array
    {
        return [
            'id' => (int) $record->id,
            'model_id' => $record->model_id !== null ? (string) $record->model_id : null,
            'model_type' => $record->model_type,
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

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function filterPersistedColumns(array $data): array
    {
        if (! Schema::hasColumn('export_templates', 'model_id')) {
            unset($data['model_id']);
        }
        if (! Schema::hasColumn('export_templates', 'model_type')) {
            unset($data['model_type']);
        }

        return $data;
    }

    private function applySearch(Builder $query, ?string $search): void
    {
        $keyword = trim((string) $search);
        if ($keyword === '') {
            return;
        }

        $like = '%'.addcslashes(mb_strtolower($keyword), '\\%_').'%';
        $query->where(static function (Builder $nested) use ($like): void {
            $nested->whereRaw('LOWER(name) LIKE ?', [$like])
                ->orWhereRaw('LOWER(slug) LIKE ?', [$like])
                ->orWhereRaw('LOWER(type) LIKE ?', [$like])
                ->orWhereRaw("LOWER(COALESCE(description, '')) LIKE ?", [$like]);
        });
    }
}
