<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\VolunteerAssignment;

use App\Helpers\DateTimeHelper;
use App\Models\Buddhist;
use App\Models\TempleEvent;
use App\Models\VolunteerAssignment;
use App\Models\VolunteerTeam;
use App\Modules\Admin\Presentation\Http\Requests\VolunteerAssignments\VolunteerAssignmentRequest;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VolunteerAssignmentManagementService
{
    /**
     * @param  array{search: ?string, sort_by: string, sort_dir: string, per_page: int}  $filters
     */
    public function paginate(array $filters): LengthAwarePaginator
    {
        $query = VolunteerAssignment::query()
            ->with([
                'team:id,team_name',
                'event:id,title',
                'buddhist:id,full_name,dharma_name',
                'creator:id,username',
                'updater:id,username',
            ]);

        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $sanitized = str_replace('%', '', mb_strtolower($search));
            $term = "%{$sanitized}%";
            $query->where(static function (Builder $q) use ($term): void {
                $q->whereRaw('LOWER(task_description) like ?', [$term])
                    ->orWhereRaw('LOWER(slug) like ?', [$term])
                    ->orWhereRaw('LOWER(status) like ?', [$term])
                    ->orWhereHas('team', static fn (Builder $t) => $t->whereRaw('LOWER(team_name) like ?', [$term]))
                    ->orWhereHas('event', static fn (Builder $e) => $e->whereRaw('LOWER(title) like ?', [$term]))
                    ->orWhereHas('buddhist', static function (Builder $b) use ($term): void {
                        $b->whereRaw('LOWER(full_name) like ?', [$term])
                            ->orWhereRaw('LOWER(dharma_name) like ?', [$term]);
                    });
            });
        }

        return $query->orderBy($filters['sort_by'], $filters['sort_dir'])
            ->paginate($filters['per_page'])
            ->through(fn (VolunteerAssignment $item): array => $this->formatRecord($item));
    }

    /**
     * @return array{total: int, active: int, completed: int, cancelled: int}
     */
    public function getStats(): array
    {
        $counts = VolunteerAssignment::query()
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status IN ('assigned', 'in_progress') THEN 1 ELSE 0 END) as active_count,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_count
            ")
            ->first();

        return [
            'total' => (int) ($counts?->total ?? 0),
            'active' => (int) ($counts?->active_count ?? 0),
            'completed' => (int) ($counts?->completed_count ?? 0),
            'cancelled' => (int) ($counts?->cancelled_count ?? 0),
        ];
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public function getStatusOptions(): array
    {
        return array_map(
            static fn (string $status): array => [
                'value' => $status,
                'label' => trans("admin.volunteerAssignments.statuses.{$status}"),
            ],
            VolunteerAssignmentRequest::VALID_STATUSES,
        );
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public function searchSelectOptions(string $type, string $search = '', ?int $selectedId = null, ?int $teamId = null): array
    {
        $raw = mb_substr(trim($search), 0, 100);
        $sanitized = str_replace('%', '', mb_strtolower($raw));
        $term = "%{$sanitized}%";

        return match ($type) {
            'teams' => $this->searchTeamOptions($raw, $term, $selectedId),
            'events' => $this->searchEventOptions($raw, $term, $selectedId),
            default => $this->searchBuddhistOptions($raw, $term, $selectedId, $teamId),
        };
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private function searchTeamOptions(string $raw, string $term, ?int $selectedId): array
    {
        return VolunteerTeam::query()
            ->where('is_active', true)
            ->when($selectedId !== null && $raw === '', static fn (Builder $q) => $q->whereKey($selectedId))
            ->when($raw !== '', static fn (Builder $q) => $q->whereRaw('LOWER(team_name) like ?', [$term]))
            ->orderBy('team_name')
            ->limit(50)
            ->get(['id', 'team_name'])
            ->map(static fn (VolunteerTeam $t): array => [
                'value' => (string) $t->id,
                'label' => $t->team_name,
            ])
            ->all();
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private function searchEventOptions(string $raw, string $term, ?int $selectedId): array
    {
        return TempleEvent::query()
            ->when($selectedId !== null && $raw === '', static fn (Builder $q) => $q->whereKey($selectedId))
            ->when($raw !== '', static fn (Builder $q) => $q->whereRaw('LOWER(title) like ?', [$term]))
            ->orderByDesc('id')
            ->limit(50)
            ->get(['id', 'title'])
            ->map(static fn (TempleEvent $e): array => [
                'value' => (string) $e->id,
                'label' => $e->title,
            ])
            ->all();
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private function searchBuddhistOptions(string $raw, string $term, ?int $selectedId, ?int $teamId = null): array
    {
        return Buddhist::query()
            ->when($teamId !== null && $teamId > 0, static function (Builder $q) use ($teamId): void {
                $q->whereHas('volunteerTeamMemberships', static function (Builder $m) use ($teamId): void {
                    $m->where('team_id', $teamId)
                        ->where('is_active', true)
                        ->whereNull('left_at');
                });
            })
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

    public function findById(int $id): ?VolunteerAssignment
    {
        return VolunteerAssignment::query()
            ->with([
                'team:id,team_name',
                'event:id,title',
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
    public function create(array $data, ?int $adminId): VolunteerAssignment
    {
        return DB::transaction(function () use ($data, $adminId): VolunteerAssignment {
            $data['slug'] = $this->resolveUniqueSlug((string) ($data['slug'] ?? ''), (string) $data['task_description']);
            $model = new VolunteerAssignment($data);
            $model->created_by = $adminId;
            $model->updated_by = $adminId;
            $model->save();

            return $model;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(VolunteerAssignment $record, array $data, ?int $adminId): bool
    {
        $data['slug'] = $this->resolveUniqueSlug(
            (string) ($data['slug'] ?? ''),
            (string) $data['task_description'],
            $record->id,
        );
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

    public function delete(VolunteerAssignment $record, ?int $adminId): void
    {
        DB::transaction(static function () use ($record, $adminId): void {
            $record->forceFill(['updated_by' => $adminId])->save();
            $record->delete();
        });
    }

    private function resolveUniqueSlug(string $slug, string $fallback, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug !== '' ? $slug : Str::limit($fallback, 60, ''));
        $base = $base !== '' ? $base : 'assignment';
        $candidate = $base;
        $counter = 1;

        while (
            VolunteerAssignment::query()
                ->where('slug', $candidate)
                ->when($ignoreId !== null, static fn (Builder $q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = "{$base}-{$counter}";
            $counter++;
        }

        return $candidate;
    }

    /**
     * @return array<string, mixed>
     */
    public function formatRecord(VolunteerAssignment $record): array
    {
        return [
            'id' => (int) $record->id,
            'slug' => $record->slug,
            'team_id' => (string) $record->team_id,
            'team_name' => $record->team?->team_name,
            'event_id' => $record->event_id !== null ? (string) $record->event_id : null,
            'event_title' => $record->event?->title,
            'buddhist_id' => (string) $record->buddhist_id,
            'buddhist_name' => $record->buddhist?->full_name,
            'dharma_name' => $record->buddhist?->dharma_name,
            'task_description' => $record->task_description,
            'shift_start' => DateTimeHelper::formatNullableDateTime($record->shift_start),
            'shift_end' => DateTimeHelper::formatNullableDateTime($record->shift_end),
            'shift_start_input' => $record->shift_start?->format('Y-m-d H:i:s') ?? '',
            'shift_end_input' => $record->shift_end?->format('Y-m-d H:i:s') ?? '',
            'status' => $record->status,
            'created_by' => $record->creator?->username,
            'updated_by' => $record->updater?->username,
            'created_at' => DateTimeHelper::formatNullableDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($record->updated_at),
            'urls' => [
                'show' => route('admin.volunteer-assignments.show', ['id' => $record->id]),
                'delete' => route('admin.volunteer-assignments.confirmDelete', ['id' => $record->id]),
            ],
        ];
    }
}
