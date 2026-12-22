<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleRefugeRegistration;

use App\Helpers\DateTimeHelper;
use App\Models\TempleRefugePeriod;
use App\Models\TempleRefugeRegistration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TempleRefugePeriodService
{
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
            $activeCount = $this->countActiveRegistrations($period);
            if ($activeCount >= (int) $period->max_participants) {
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
     * @return array<int, array{value: string, label: string, ceremony_date: string}>
     */
    public function getPeriodOptions(): array
    {
        if (! Schema::hasTable('temple_refuge_periods')) {
            return [];
        }

        return TempleRefugePeriod::query()
            ->where('is_active', true)
            ->orderByDesc('ceremony_date')
            ->get(['id', 'title', 'ceremony_date', 'is_open'])
            ->map(static fn (TempleRefugePeriod $period): array => [
                'value' => (string) $period->id,
                'label' => $period->title.' ('.DateTimeHelper::formatNullableDate($period->ceremony_date).')',
                'ceremony_date' => $period->ceremony_date?->format('Y-m-d') ?? '',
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

            if (! empty($data['is_open'])) {
                TempleRefugePeriod::query()
                    ->when($periodId !== null, static fn ($q) => $q->where('id', '!=', $periodId))
                    ->where('is_open', true)
                    ->update(['is_open' => false, 'updated_by' => $adminId]);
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
        $registeredCount = $this->countActiveRegistrations($period);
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
        ];
    }
}
