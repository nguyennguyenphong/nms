<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\VolunteerTeam;

use App\Helpers\DateTimeHelper;
use App\Models\Buddhist;
use App\Models\VolunteerTeam;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class VolunteerTeamManagementService
{
    /**
     * @param  array{search: string, sort_by: string, sort_dir: string, per_page: int}  $filters
     */
    public function paginate(array $filters): LengthAwarePaginator
    {
        $query = VolunteerTeam::query()
            ->with(['leader:id,full_name,dharma_name', 'creator:id,username', 'updater:id,username'])
            ->withCount([
                'members',
                'members as active_members_count' => static fn (Builder $q) => $q->where('is_active', true)->whereNull('left_at'),
            ]);

        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $sanitized = str_replace('%', '', mb_strtolower($search));
            $term = "%{$sanitized}%";
            $query->where(static function (Builder $q) use ($term): void {
                $q->whereRaw('LOWER(team_name) like ?', [$term])
                    ->orWhereRaw('LOWER(slug) like ?', [$term])
                    ->orWhereRaw('LOWER(description) like ?', [$term]);
            });
        }

        return $query->orderBy($filters['sort_by'], $filters['sort_dir'])
            ->paginate($filters['per_page'])
            ->through(fn (VolunteerTeam $item): array => $this->formatRecord($item));
    }

    /**
     * @return array{total: int, active: int, inactive: int, deleted: int}
     */
    public function getStats(): array
    {
        $counts = VolunteerTeam::withTrashed()
            ->selectRaw('
                SUM(CASE WHEN deleted_at IS NULL THEN 1 ELSE 0 END) as total,
                SUM(CASE WHEN deleted_at IS NULL AND is_active = true THEN 1 ELSE 0 END) as active_count,
                SUM(CASE WHEN deleted_at IS NULL AND is_active = false THEN 1 ELSE 0 END) as inactive_count,
                SUM(CASE WHEN deleted_at IS NOT NULL THEN 1 ELSE 0 END) as deleted_count
            ')
            ->first();

        return [
            'total' => (int) ($counts?->total ?? 0),
            'active' => (int) ($counts?->active_count ?? 0),
            'inactive' => (int) ($counts?->inactive_count ?? 0),
            'deleted' => (int) ($counts?->deleted_count ?? 0),
        ];
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public function searchLeaderOptions(string $search = '', ?int $selectedId = null): array
    {
        $raw = mb_substr(trim($search), 0, 100);
        $sanitized = str_replace('%', '', mb_strtolower($raw));
        $term = "%{$sanitized}%";

        return Buddhist::query()
            ->when($selectedId !== null && $raw === '', static fn (Builder $q) => $q->whereKey($selectedId))
            ->when($raw !== '', static function (Builder $q) use ($term): void {
                $q->where(static function (Builder $sub) use ($term): void {
                    $sub->whereRaw('LOWER(full_name) like ?', [$term])
                        ->orWhereRaw('LOWER(dharma_name) like ?', [$term]);
                });
            })
            ->orderBy('full_name')
            ->limit(50)
            ->get(['id', 'full_name', 'dharma_name'])
            ->map(static fn (Buddhist $b): array => [
                'value' => (string) $b->id,
                'label' => trim($b->full_name.($b->dharma_name ? " ({$b->dharma_name})" : '')),
            ])
            ->all();
    }

    public function findById(int $id): ?VolunteerTeam
    {
        return VolunteerTeam::query()
            ->with(['leader:id,full_name,dharma_name', 'creator:id,username', 'updater:id,username'])
            ->withCount([
                'members',
                'members as active_members_count' => static fn (Builder $q) => $q->where('is_active', true)->whereNull('left_at'),
            ])
            ->whereKey($id)
            ->first();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getCurrentlyOpenTeams(): array
    {
        return VolunteerTeam::query()
            ->currentlyOpenRegistration()
            ->with('leader:id,full_name,dharma_name')
            ->withCount([
                'members as active_members_count' => static fn (Builder $q) => $q->where('is_active', true)->whereNull('left_at'),
            ])
            ->orderBy('team_name')
            ->get()
            ->filter(static fn (VolunteerTeam $team): bool => $team->max_members === null || (int) $team->active_members_count < (int) $team->max_members)
            ->map(fn (VolunteerTeam $team): array => $this->formatRecord($team))
            ->values()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, ?int $adminId): VolunteerTeam
    {
        return DB::transaction(static function () use ($data, $adminId): VolunteerTeam {
            $trashed = VolunteerTeam::withTrashed()
                ->where('slug', $data['slug'])
                ->whereNotNull('deleted_at')
                ->first();

            $model = $trashed ?? new VolunteerTeam;
            if ($trashed !== null) {
                $trashed->restore();
            } else {
                $model->created_by = $adminId;
            }

            $model->fill($data);
            $model->updated_by = $adminId;
            $model->save();

            return $model;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(VolunteerTeam $record, array $data, ?int $adminId): bool
    {
        $record->fill($data);
        if (! $record->isDirty()) {
            return false;
        }

        DB::transaction(static function () use ($record, $adminId): void {
            $record->updated_by = $adminId;
            $record->save();
        });

        return true;
    }

    public function delete(VolunteerTeam $record, ?int $adminId): void
    {
        DB::transaction(static function () use ($record, $adminId): void {
            $record->forceFill(['updated_by' => $adminId])->save();
            $record->delete();
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function formatRecord(VolunteerTeam $record): array
    {
        $activeCount = (int) ($record->active_members_count ?? $record->members_count ?? 0);
        $remainingSlots = $record->max_members !== null ? max(0, (int) $record->max_members - $activeCount) : null;

        return [
            'id' => $record->id,
            'team_name' => $record->team_name,
            'slug' => $record->slug,
            'description' => $record->description,
            'leader_id' => $record->leader_id ? (string) $record->leader_id : null,
            'leader_name' => $record->leader?->full_name,
            'members_count' => (int) ($record->members_count ?? 0),
            'active_members_count' => $activeCount,
            'is_active' => (bool) $record->is_active,
            'is_registration_open' => (bool) $record->is_registration_open,
            'is_currently_open' => $record->isCurrentlyOpenForRegistration() && ($remainingSlots === null || $remainingSlots > 0),
            'registration_opens_at' => DateTimeHelper::formatNullableDateTime($record->registration_opens_at),
            'registration_closes_at' => DateTimeHelper::formatNullableDateTime($record->registration_closes_at),
            'registration_opens_at_input' => $record->registration_opens_at?->format('Y-m-d H:i:s') ?? '',
            'registration_closes_at_input' => $record->registration_closes_at?->format('Y-m-d H:i:s') ?? '',
            'max_members' => $record->max_members !== null ? (int) $record->max_members : null,
            'remaining_slots' => $remainingSlots,
            'created_by' => $record->creator?->username,
            'updated_by' => $record->updater?->username,
            'created_at' => DateTimeHelper::formatDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatDateTime($record->updated_at),
            'urls' => [
                'show' => route('admin.volunteer-teams.show', ['id' => $record->id]),
                'delete' => route('admin.volunteer-teams.confirmDelete', ['id' => $record->id]),
            ],
        ];
    }
}
