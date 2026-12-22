<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleAchievement;

use App\Helpers\DateTimeHelper;
use App\Models\TempleAchievement;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class TempleAchievementManagementService
{
    public function __construct(
        private readonly TempleAchievementMediaHelper $mediaHelper,
    ) {}

    public const SORT_MAP = [
        'achievementName' => 'achievement_name',
        'achievement_name' => 'achievement_name',
        'slug' => 'slug',
        'displayOrder' => 'display_order',
        'display_order' => 'display_order',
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
        $query = TempleAchievement::query()->with(['creator:id,username', 'updater:id,username']);
        $this->applySearch($query, $filters['search']);
        $query->orderBy($filters['sort_by'], $filters['sort_dir'])->orderBy('id');

        return $query->paginate($filters['per_page'])
            ->through(fn (TempleAchievement $item): array => $this->formatRecord($item));
    }

    /**
     * @return array{total: int, active: int, inactive: int}
     */
    public function getStats(): array
    {
        $counts = TempleAchievement::query()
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

    public function findById(int $id): ?TempleAchievement
    {
        return TempleAchievement::query()
            ->with(['creator:id,username', 'updater:id,username'])
            ->whereKey($id)
            ->first();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createAchievement(array $data, ?int $adminId): TempleAchievement
    {
        return DB::transaction(function () use ($data, $adminId): TempleAchievement {
            $trashed = ! empty($data['slug'])
                ? TempleAchievement::withTrashed()
                    ->where('slug', $data['slug'])
                    ->whereNotNull('deleted_at')
                    ->first()
                : null;

            $record = $trashed ?? new TempleAchievement;
            if ($trashed !== null) {
                $trashed->restore();
            } else {
                $record->created_by = $adminId;
            }

            $record->fill($data);
            $record->updated_by = $adminId;
            $record->save();
            $this->mediaHelper->dispatchSync($record, $adminId);

            return $record;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateAchievement(TempleAchievement $record, array $data, ?int $adminId): bool
    {
        if (empty($data['slug'])) {
            $data['slug'] = $record->achievement_name !== ($data['achievement_name'] ?? '')
                ? null
                : $record->slug;
        }

        $record->fill($data);
        $changed = $record->isDirty();

        if ($changed) {
            DB::transaction(function () use ($record, $adminId): void {
                $record->updated_by = $adminId;
                $record->save();
                $this->mediaHelper->dispatchSync($record, $adminId);
            });
        }

        return $changed;
    }

    public function deleteAchievement(TempleAchievement $record, ?int $adminId): void
    {
        DB::transaction(static function () use ($record, $adminId): void {
            $record->forceFill(['updated_by' => $adminId])->save();
            $record->delete();
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function formatRecord(TempleAchievement $record): array
    {
        return [
            'id' => (int) $record->id,
            'achievement_name' => $record->achievement_name,
            'slug' => $record->slug,
            'achievement_image' => $record->achievement_image,
            'achievement_icon' => $record->achievement_icon,
            'achievement_icon_color' => $record->achievement_icon_color,
            'display_order' => (int) $record->display_order,
            'is_active' => (bool) $record->is_active,
            'created_at' => DateTimeHelper::formatNullableDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($record->updated_at),
            'created_by_name' => $record->creator?->username,
            'updated_by_name' => $record->updater?->username,
            'urls' => [
                'show' => route('admin.temple-achievements.show', ['id' => $record->id]),
                'deleteConfirmation' => route('admin.temple-achievements.confirmDelete', ['id' => $record->id]),
            ],
        ];
    }

    /**
     * @param  Builder<TempleAchievement>  $query
     */
    private function applySearch(Builder $query, ?string $search): void
    {
        if ($search === null || trim($search) === '') {
            return;
        }

        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], trim($search));
        $pattern = '%'.mb_strtolower($escaped).'%';

        $query->where(static function (Builder $sub) use ($pattern): void {
            $sub->whereRaw('LOWER(achievement_name) like ?', [$pattern])
                ->orWhereRaw('LOWER(COALESCE(slug, \'\')) like ?', [$pattern]);
        });
    }
}
