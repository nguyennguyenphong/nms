<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleTag;

use App\Helpers\DateTimeHelper;
use App\Models\TempleTag;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class TempleTagManagementService
{
    public const SORT_MAP = [
        'name' => 'name',
        'slug' => 'slug',
        'usageCount' => 'taggables_count',
        'usage_count' => 'taggables_count',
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
        $query = TempleTag::query()
            ->with(['creator:id,username', 'updater:id,username'])
            ->withCount('taggables');

        $this->applySearch($query, $filters['search']);
        $query->orderBy($filters['sort_by'], $filters['sort_dir'])->orderBy('id');

        return $query->paginate($filters['per_page'])
            ->through(fn (TempleTag $item): array => $this->formatRecord($item));
    }

    /**
     * @return array{total: int, inUse: int, unused: int}
     */
    public function getStats(): array
    {
        $total = TempleTag::query()->count();
        $inUse = TempleTag::query()->whereHas('taggables')->count();

        return [
            'total' => $total,
            'inUse' => $inUse,
            'unused' => max(0, $total - $inUse),
        ];
    }

    public function findById(int $id): ?TempleTag
    {
        return TempleTag::query()
            ->with(['creator:id,username', 'updater:id,username'])
            ->withCount('taggables')
            ->whereKey($id)
            ->first();
    }

    /**
     * @param  array{name: string, slug: string}  $data
     */
    public function createTag(array $data, ?int $adminId): TempleTag
    {
        return DB::transaction(static function () use ($data, $adminId): TempleTag {
            $trashed = TempleTag::withTrashed()
                ->where('slug', $data['slug'])
                ->whereNotNull('deleted_at')
                ->first();

            $record = $trashed ?? new TempleTag;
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
    }

    /**
     * @param  array{name: string, slug: string}  $data
     */
    public function updateTag(TempleTag $record, array $data, ?int $adminId): bool
    {
        $record->fill($data);
        $changed = $record->isDirty();

        if ($changed) {
            DB::transaction(static function () use ($record, $adminId): void {
                $record->updated_by = $adminId;
                $record->save();
            });
        }

        return $changed;
    }

    public function resolveDeleteError(?TempleTag $record): ?string
    {
        $error = null;
        if ($record === null) {
            $error = trans('admin.messages.notFound');
        } elseif ($record->taggables()->exists()) {
            $error = trans('admin.templeTags.cannotDeleteInUse');
        }

        return $error;
    }

    public function deleteTag(TempleTag $record, ?int $adminId): void
    {
        DB::transaction(static function () use ($record, $adminId): void {
            $record->forceFill(['updated_by' => $adminId])->save();
            $record->delete();
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function formatRecord(TempleTag $record): array
    {
        $usageCount = (int) ($record->taggables_count ?? $record->taggables()->count());

        return [
            'id' => (int) $record->id,
            'name' => $record->name,
            'slug' => $record->slug,
            'usage_count' => $usageCount,
            'created_at' => DateTimeHelper::formatNullableDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($record->updated_at),
            'created_by_name' => $record->creator?->username,
            'updated_by_name' => $record->updater?->username,
            'urls' => [
                'show' => route('admin.temple-tags.show', ['id' => $record->id]),
                'deleteConfirmation' => $usageCount > 0 ? null : route('admin.temple-tags.confirmDelete', ['id' => $record->id]),
            ],
        ];
    }

    /**
     * @param  Builder<TempleTag>  $query
     */
    private function applySearch(Builder $query, ?string $search): void
    {
        if ($search === null || trim($search) === '') {
            return;
        }

        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], trim($search));
        $pattern = '%'.mb_strtolower($escaped).'%';

        $query->where(static function (Builder $sub) use ($pattern): void {
            $sub->whereRaw('LOWER(name) like ?', [$pattern])
                ->orWhereRaw('LOWER(slug) like ?', [$pattern]);
        });
    }
}
