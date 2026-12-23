<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\VolunteerTeamMember;

use App\Helpers\DateTimeHelper;
use App\Models\Buddhist;
use App\Models\VolunteerTeam;
use App\Models\VolunteerTeamMember;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class VolunteerTeamMemberManagementService
{
    /**
     * @param  array{search: ?string, sort_by: string, sort_dir: string, per_page: int}  $filters
     */
    public function paginate(array $filters): LengthAwarePaginator
    {
        $query = VolunteerTeamMember::query()
            ->with([
                'team:id,team_name',
                'buddhist:id,full_name,dharma_name',
                'creator:id,username',
                'updater:id,username',
            ]);

        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $sanitized = str_replace('%', '', mb_strtolower($search));
            $term = "%{$sanitized}%";
            $query->where(static function (Builder $q) use ($term): void {
                $q->whereHas('team', static fn (Builder $t) => $t->whereRaw('LOWER(team_name) like ?', [$term]))
                    ->orWhereHas('buddhist', static function (Builder $b) use ($term): void {
                        $b->whereRaw('LOWER(full_name) like ?', [$term])
                            ->orWhereRaw('LOWER(dharma_name) like ?', [$term]);
                    });
            });
        }

        return $query->orderBy($filters['sort_by'], $filters['sort_dir'])
            ->paginate($filters['per_page'])
            ->through(fn (VolunteerTeamMember $item): array => $this->formatRecord($item));
    }

    /**
     * @return array{total: int, active: int, inactive: int, left: int}
     */
    public function getStats(): array
    {
        $counts = VolunteerTeamMember::query()
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN is_active = true THEN 1 ELSE 0 END) as active_count,
                SUM(CASE WHEN is_active = false THEN 1 ELSE 0 END) as inactive_count,
                SUM(CASE WHEN left_at IS NOT NULL THEN 1 ELSE 0 END) as left_count
            ')
            ->first();

        return [
            'total' => (int) ($counts?->total ?? 0),
            'active' => (int) ($counts?->active_count ?? 0),
            'inactive' => (int) ($counts?->inactive_count ?? 0),
            'left' => (int) ($counts?->left_count ?? 0),
        ];
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public function searchSelectOptions(string $type, string $search = '', ?int $selectedId = null): array
    {
        $raw = mb_substr(trim($search), 0, 100);
        $sanitized = str_replace('%', '', mb_strtolower($raw));
        $term = "%{$sanitized}%";

        if ($type === 'teams') {
            return VolunteerTeam::query()
                ->where('is_active', true)
                ->when($selectedId !== null && $raw === '', static fn (Builder $q) => $q->whereKey($selectedId))
                ->when($raw !== '', static fn (Builder $q) => $q->whereRaw('LOWER(team_name) like ?', [$term]))
                ->orderBy('team_name')
                ->limit(50)
                ->get(['id', 'team_name'])
                ->map(static fn (VolunteerTeam $team): array => [
                    'value' => (string) $team->id,
                    'label' => $team->team_name,
                ])
                ->all();
        }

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

    public function findById(int $id): ?VolunteerTeamMember
    {
        return VolunteerTeamMember::query()
            ->with([
                'team:id,team_name',
                'buddhist:id,full_name,dharma_name',
                'creator:id,username',
                'updater:id,username',
            ])
            ->whereKey($id)
            ->first();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, ?int $adminId): VolunteerTeamMember
    {
        return DB::transaction(static function () use ($data, $adminId): VolunteerTeamMember {
            $model = new VolunteerTeamMember($data);
            $model->created_by = $adminId;
            $model->updated_by = $adminId;
            $model->save();

            return $model;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(VolunteerTeamMember $record, array $data, ?int $adminId): bool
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

    public function delete(VolunteerTeamMember $record): void
    {
        DB::transaction(static function () use ($record): void {
            $record->delete();
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function formatRecord(VolunteerTeamMember $record): array
    {
        return [
            'id' => $record->id,
            'team_id' => (string) $record->team_id,
            'team_name' => $record->team?->team_name,
            'buddhist_id' => (string) $record->buddhist_id,
            'buddhist_name' => $record->buddhist?->full_name,
            'dharma_name' => $record->buddhist?->dharma_name,
            'joined_at' => DateTimeHelper::formatDate($record->joined_at),
            'left_at' => DateTimeHelper::formatDate($record->left_at),
            'joined_at_input' => $record->joined_at?->format('Y-m-d') ?? '',
            'left_at_input' => $record->left_at?->format('Y-m-d') ?? '',
            'is_active' => (bool) $record->is_active,
            'created_by' => $record->creator?->username,
            'updated_by' => $record->updater?->username,
            'created_at' => DateTimeHelper::formatDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatDateTime($record->updated_at),
            'urls' => [
                'show' => route('admin.volunteer-team-members.show', ['id' => $record->id]),
                'delete' => route('admin.volunteer-team-members.confirmDelete', ['id' => $record->id]),
            ],
        ];
    }
}
