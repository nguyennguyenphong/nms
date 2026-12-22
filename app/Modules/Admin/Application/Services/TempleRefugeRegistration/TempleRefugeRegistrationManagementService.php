<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleRefugeRegistration;

use App\Helpers\DateTimeHelper;
use App\Models\Buddhist;
use App\Models\TempleRefugeRegistration;
use App\Modules\Admin\Presentation\Http\Requests\TempleRefugeRegistrations\TempleRefugeRegistrationRequest;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TempleRefugeRegistrationManagementService
{
    public const SORT_MAP = [
        'fullName' => 'full_name',
        'full_name' => 'full_name',
        'ceremonyDate' => 'ceremony_date',
        'ceremony_date' => 'ceremony_date',
        'status' => 'status',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'updatedAt' => 'updated_at',
        'updated_at' => 'updated_at',
    ];

    public function __construct(
        private readonly TempleRefugePeriodService $periodService,
    ) {}

    /**
     * @param  array{search: ?string, sort_by: string, sort_dir: string, per_page: int}  $filters
     */
    public function paginate(array $filters): LengthAwarePaginator
    {
        $query = TempleRefugeRegistration::query()
            ->with(['buddhist:id,full_name', 'period:id,title', 'creator:id,username', 'updater:id,username']);
        $this->applySearch($query, $filters['search']);
        $query->orderBy($filters['sort_by'], $filters['sort_dir'])->orderBy('id');

        return $query->paginate($filters['per_page'])
            ->through(fn (TempleRefugeRegistration $item): array => $this->formatRecord($item));
    }

    /**
     * @return array{total: int, pending: int, completed: int}
     */
    public function getStats(): array
    {
        $counts = TempleRefugeRegistration::query()
            ->selectRaw("COUNT(*) as total, SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count, SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count")
            ->first();

        return [
            'total' => (int) ($counts?->total ?? 0),
            'pending' => (int) ($counts?->pending_count ?? 0),
            'completed' => (int) ($counts?->completed_count ?? 0),
        ];
    }

    public function findById(int $id): ?TempleRefugeRegistration
    {
        return TempleRefugeRegistration::query()
            ->with(['buddhist:id,full_name', 'period:id,title', 'creator:id,username', 'updater:id,username'])
            ->whereKey($id)
            ->first();
    }

    /**
     * @return array<string, mixed>
     */
    public function getFormOptions(): array
    {
        return [
            'buddhistOptions' => Buddhist::query()
                ->with('user:id,phone')
                ->orderBy('full_name')
                ->limit(500)
                ->get(['id', 'user_id', 'full_name', 'dharma_name'])
                ->map(static fn (Buddhist $b): array => [
                    'value' => (string) $b->id,
                    'label' => trim(
                        $b->full_name
                        .($b->dharma_name ? ' — '.$b->dharma_name : '')
                        .($b->user?->phone ? ' ('.$b->user->phone.')' : '')
                    ),
                ])
                ->all(),
            'periodOptions' => $this->periodService->getPeriodOptions(),
            'genderOptions' => array_map(static fn (string $value): array => [
                'value' => $value,
                'label' => trans('admin.templeRefugeRegistrations.genders.'.$value),
            ], TempleRefugeRegistrationRequest::VALID_GENDERS),
            'statusOptions' => array_map(static fn (string $value): array => [
                'value' => $value,
                'label' => trans('admin.templeRefugeRegistrations.statuses.'.$value),
            ], TempleRefugeRegistrationRequest::VALID_STATUSES),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createRegistration(array $data, ?int $adminId): TempleRefugeRegistration
    {
        $payload = $this->filterPersistedColumns($data);

        return DB::transaction(function () use ($payload, $adminId): TempleRefugeRegistration {
            $record = new TempleRefugeRegistration($payload);
            $record->created_by = $adminId;
            $record->updated_by = $adminId;
            $record->save();
            $this->syncLinkedBuddhist($record, $adminId);

            return $record;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateRegistration(TempleRefugeRegistration $record, array $data, ?int $adminId): bool
    {
        $payload = $this->filterPersistedColumns($data);

        if (empty($payload['slug'])) {
            $payload['slug'] = $record->full_name !== ($payload['full_name'] ?? '')
                ? null
                : $record->slug;
        }

        $record->fill($payload);
        $changed = $record->isDirty();

        if ($changed) {
            DB::transaction(function () use ($record, $adminId): void {
                $record->updated_by = $adminId;
                $record->save();
                $this->syncLinkedBuddhist($record, $adminId);
            });
        }

        return $changed;
    }

    public function deleteRegistration(TempleRefugeRegistration $record, ?int $adminId): void
    {
        DB::transaction(static function () use ($record, $adminId): void {
            $record->forceFill(['updated_by' => $adminId])->save();
            $record->delete();
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function formatRecord(TempleRefugeRegistration $record): array
    {
        return [
            'id' => (int) $record->id,
            'slug' => $record->slug,
            'period_id' => $record->period_id !== null ? (string) $record->period_id : null,
            'period_title' => $record->period?->title,
            'buddhist_id' => $record->buddhist_id !== null ? (string) $record->buddhist_id : null,
            'buddhist_name' => $record->buddhist?->full_name,
            'full_name' => $record->full_name,
            'gender' => $record->gender,
            'date_of_birth' => $record->date_of_birth?->format('Y-m-d'),
            'date_of_birth_formatted' => DateTimeHelper::formatNullableDate($record->date_of_birth),
            'phone' => $record->phone,
            'email' => $record->email,
            'address' => $record->address,
            'desired_dharma_name' => $record->desired_dharma_name,
            'assigned_dharma_name' => $record->assigned_dharma_name,
            'refuge_master' => $record->refuge_master,
            'certificate_number' => $record->certificate_number,
            'ceremony_date' => $record->ceremony_date?->format('Y-m-d'),
            'ceremony_date_formatted' => DateTimeHelper::formatNullableDate($record->ceremony_date),
            'status' => $record->status,
            'note' => $record->note,
            'created_at' => DateTimeHelper::formatNullableDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($record->updated_at),
            'created_by_name' => $record->creator?->username,
            'updated_by_name' => $record->updater?->username,
            'urls' => [
                'show' => route('admin.temple-refuge-registrations.show', ['id' => $record->id]),
                'deleteConfirmation' => route('admin.temple-refuge-registrations.confirmDelete', ['id' => $record->id]),
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function filterPersistedColumns(array $data): array
    {
        if (! Schema::hasColumn('temple_refuge_registrations', 'period_id')) {
            unset($data['period_id']);
        }

        return $data;
    }

    private function syncLinkedBuddhist(TempleRefugeRegistration $record, ?int $adminId): void
    {
        if ($record->status !== 'completed' || $record->buddhist_id === null) {
            return;
        }

        $buddhist = Buddhist::query()->whereKey($record->buddhist_id)->first();
        if ($buddhist === null) {
            return;
        }

        $buddhist->forceFill([
            'has_taken_refuge' => true,
            'refuge_date' => $record->ceremony_date,
            'refuge_master' => $record->refuge_master ?: $buddhist->refuge_master,
            'refuge_certificate_number' => $record->certificate_number ?: $buddhist->refuge_certificate_number,
            'dharma_name' => $record->assigned_dharma_name ?: $buddhist->dharma_name,
            'updated_by' => $adminId,
        ])->save();
    }

    private function applySearch(Builder $query, ?string $search): void
    {
        $keyword = trim((string) $search);
        if ($keyword === '') {
            return;
        }

        $like = '%'.addcslashes(mb_strtolower($keyword), '\\%_').'%';
        $query->where(static function (Builder $nested) use ($like): void {
            $nested->whereRaw('LOWER(full_name) LIKE ?', [$like])
                ->orWhereRaw('LOWER(phone) LIKE ?', [$like])
                ->orWhereRaw("LOWER(COALESCE(email, '')) LIKE ?", [$like])
                ->orWhereRaw("LOWER(COALESCE(assigned_dharma_name, '')) LIKE ?", [$like])
                ->orWhereRaw("LOWER(COALESCE(certificate_number, '')) LIKE ?", [$like])
                ->orWhereRaw('LOWER(status) LIKE ?', [$like]);
        });
    }
}
