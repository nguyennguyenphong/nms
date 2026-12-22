<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleRefugeRegistration;

use App\Helpers\DateTimeHelper;
use App\Models\TempleRefugePeriod;
use App\Models\TempleRefugeRegistration;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TempleRefugePeriodService
{
    public const SORT_MAP = [
        'title' => 'title',
        'slug' => 'slug',
        'ceremonyDate' => 'ceremony_date',
        'ceremony_date' => 'ceremony_date',
        'isOpen' => 'is_open',
        'is_open' => 'is_open',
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
        $query = TempleRefugePeriod::query()
            ->with(['creator:id,username', 'updater:id,username'])
            ->withCount(['registrations as active_registrations_count' => static function (Builder $nested): void {
                $nested->where('status', '!=', 'cancelled');
            }]);

        $this->applySearch($query, $filters['search']);
        $query->orderBy($filters['sort_by'], $filters['sort_dir'])->orderBy('id');

        return $query->paginate($filters['per_page'])
            ->through(fn (TempleRefugePeriod $period): array => $this->formatPeriod($period));
    }

    /**
     * @return array{total: int, open: int, active: int}
     */
    public function getStats(): array
    {
        $counts = TempleRefugePeriod::query()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_open = true AND is_active = true THEN 1 ELSE 0 END) as open_count, SUM(CASE WHEN is_active = true THEN 1 ELSE 0 END) as active_count')
            ->first();

        return [
            'total' => (int) ($counts?->total ?? 0),
            'open' => (int) ($counts?->open_count ?? 0),
            'active' => (int) ($counts?->active_count ?? 0),
        ];
    }

    public function findById(int $id): ?TempleRefugePeriod
    {
        return TempleRefugePeriod::query()
            ->with(['creator:id,username', 'updater:id,username'])
            ->whereKey($id)
            ->first();
    }

    public function getCurrentOpenPeriod(): ?TempleRefugePeriod
    {
        if (! Schema::hasTable('temple_refuge_periods')) {
            return null;
        }

        $period = TempleRefugePeriod::query()
            ->currentlyOpen()
            ->orderByDesc('ceremony_date')
            ->orderByDesc('id')
            ->first();

        if ($period !== null && $period->max_participants !== null) {
            if ($this->countActiveRegistrations($period) >= (int) $period->max_participants) {
                return null;
            }
        }

        return $period;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getCurrentPeriodForAdmin(): ?array
    {
        if (! Schema::hasTable('temple_refuge_periods')) {
            return null;
        }

        $period = TempleRefugePeriod::query()
            ->where('is_active', true)
            ->orderByDesc('is_open')
            ->orderByDesc('ceremony_date')
            ->orderByDesc('id')
            ->first();

        return $period !== null ? $this->formatPeriod($period) : null;
    }

    /**
     * @return array<int, array{value: string, label: string, ceremony_date: string, refuge_master: string}>
     */
    public function getPeriodOptions(): array
    {
        if (! Schema::hasTable('temple_refuge_periods')) {
            return [];
        }

        return TempleRefugePeriod::query()
            ->where('is_active', true)
            ->orderByDesc('ceremony_date')
            ->get(['id', 'title', 'ceremony_date', 'refuge_master'])
            ->map(static fn (TempleRefugePeriod $period): array => [
                'value' => (string) $period->id,
                'label' => $period->title.' ('.DateTimeHelper::formatNullableDate($period->ceremony_date).')',
                'ceremony_date' => $period->ceremony_date?->format('Y-m-d') ?? '',
                'refuge_master' => (string) ($period->refuge_master ?? ''),
            ])
            ->all();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function savePeriod(array $data, ?int $adminId, ?int $periodId = null): TempleRefugePeriod
    {
        return DB::transaction(static function () use ($data, $adminId, $periodId): TempleRefugePeriod {
            $period = $periodId !== null
                ? TempleRefugePeriod::query()->whereKey($periodId)->firstOrFail()
                : new TempleRefugePeriod(['created_by' => $adminId]);

            if (! empty($data['is_open']) && ! empty($data['is_active'])) {
                TempleRefugePeriod::query()
                    ->when($periodId !== null, static fn ($q) => $q->where('id', '!=', $periodId))
                    ->where('is_open', true)
                    ->update(['is_open' => false, 'updated_by' => $adminId]);
            }

            if (empty($data['is_active'])) {
                $data['is_open'] = false;
            }

            $period->fill($data);
            $period->updated_by = $adminId;
            $period->save();

            return $period;
        });
    }

    public function toggleOpen(TempleRefugePeriod $period, bool $isOpen, ?int $adminId): TempleRefugePeriod
    {
        return DB::transaction(static function () use ($period, $isOpen, $adminId): TempleRefugePeriod {
            if ($isOpen) {
                TempleRefugePeriod::query()
                    ->where('id', '!=', $period->id)
                    ->where('is_open', true)
                    ->update(['is_open' => false, 'updated_by' => $adminId]);
            }

            $period->forceFill([
                'is_open' => $isOpen,
                'is_active' => true,
                'updated_by' => $adminId,
            ])->save();

            return $period;
        });
    }

    public function deletePeriod(TempleRefugePeriod $period, ?int $adminId): bool
    {
        if ($this->countActiveRegistrations($period) > 0) {
            return false;
        }

        DB::transaction(static function () use ($period, $adminId): void {
            $period->forceFill(['is_open' => false, 'updated_by' => $adminId])->save();
            $period->delete();
        });

        return true;
    }

    public function countActiveRegistrations(TempleRefugePeriod $period): int
    {
        return TempleRefugeRegistration::query()
            ->where('period_id', $period->id)
            ->where('status', '!=', 'cancelled')
            ->count();
    }

    /**
     * @return array<string, mixed>
     */
    public function formatPeriod(TempleRefugePeriod $period): array
    {
        $registeredCount = isset($period->active_registrations_count)
            ? (int) $period->active_registrations_count
            : $this->countActiveRegistrations($period);
        $maxParticipants = $period->max_participants !== null ? (int) $period->max_participants : null;

        return [
            'id' => (int) $period->id,
            'title' => $period->title,
            'slug' => $period->slug,
            'ceremony_date' => $period->ceremony_date?->format('Y-m-d'),
            'ceremony_date_formatted' => DateTimeHelper::formatNullableDate($period->ceremony_date),
            'registration_start_at' => $period->registration_start_at?->format('Y-m-d H:i:s'),
            'registration_end_at' => $period->registration_end_at?->format('Y-m-d H:i:s'),
            'max_participants' => $maxParticipants,
            'registered_count' => $registeredCount,
            'remaining_slots' => $maxParticipants !== null ? max(0, $maxParticipants - $registeredCount) : null,
            'refuge_master' => $period->refuge_master,
            'location' => $period->location,
            'description' => $period->description,
            'is_open' => (bool) $period->is_open,
            'is_active' => (bool) $period->is_active,
            'created_at' => DateTimeHelper::formatNullableDateTime($period->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($period->updated_at),
            'created_by_name' => $period->creator?->username,
            'updated_by_name' => $period->updater?->username,
            'urls' => [
                'show' => route('admin.temple-refuge-periods.show', ['id' => $period->id]),
                'deleteConfirmation' => route('admin.temple-refuge-periods.confirmDelete', ['id' => $period->id]),
            ],
        ];
    }

    private function applySearch(Builder $query, ?string $search): void
    {
        $keyword = trim((string) $search);
        if ($keyword === '') {
            return;
        }

        $like = '%'.addcslashes(mb_strtolower($keyword), '\\%_').'%';
        $query->where(static function (Builder $nested) use ($like): void {
            $nested->whereRaw('LOWER(title) LIKE ?', [$like])
                ->orWhereRaw('LOWER(slug) LIKE ?', [$like])
                ->orWhereRaw("LOWER(COALESCE(location, '')) LIKE ?", [$like])
                ->orWhereRaw("LOWER(COALESCE(refuge_master, '')) LIKE ?", [$like]);
        });
    }
}
