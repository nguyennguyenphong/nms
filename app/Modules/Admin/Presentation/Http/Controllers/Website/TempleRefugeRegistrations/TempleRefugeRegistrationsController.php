<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleRefugeRegistrations;

use App\Helpers\DateTimeHelper;
use App\Models\Buddhist;
use App\Models\TempleRefugeRegistration;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\TempleRefugeRegistrations\TempleRefugeRegistrationRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class TempleRefugeRegistrationsController extends Controller
{
    use HandlesResourceCrud;

    private const SORT_MAP = [
        'fullName' => 'full_name',
        'ceremonyDate' => 'ceremony_date',
        'status' => 'status',
        'updatedAt' => 'updated_at',
    ];

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, self::SORT_MAP, 'ceremonyDate');
        $query = TempleRefugeRegistration::query()->with(['buddhist:id,full_name']);
        $this->applyLikeSearch($query, $filters['search'], ['full_name', 'phone', 'email', 'assigned_dharma_name', 'certificate_number', 'status']);
        $query->orderBy($filters['sort_by'], $filters['sort_dir']);

        $items = $query->paginate($filters['per_page'])
            ->through(fn (TempleRefugeRegistration $item): array => $this->formatRecord($item));

        $counts = TempleRefugeRegistration::query()
            ->selectRaw("COUNT(*) as total, SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count, SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count")
            ->first();

        return Inertia::render('admin/temple-refuge-registrations/index', [
            'items' => $items,
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => [
                'total' => (int) ($counts?->total ?? 0),
                'pending' => (int) ($counts?->pending_count ?? 0),
                'completed' => (int) ($counts?->completed_count ?? 0),
            ],
            'urls' => [
                'index' => route('admin.temple-refuge-registrations.index'),
                'create' => route('admin.temple-refuge-registrations.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/temple-refuge-registrations/create', [
            ...$this->formOptions(),
            'urls' => [
                'index' => route('admin.temple-refuge-registrations.index'),
                'store' => route('admin.temple-refuge-registrations.store'),
            ],
        ]);
    }

    public function store(TempleRefugeRegistrationRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $adminId = Auth::guard('admin')->id();

            $model = DB::transaction(static function () use ($data, $adminId): TempleRefugeRegistration {
                $record = new TempleRefugeRegistration($data);
                $record->created_by = $adminId;
                $record->updated_by = $adminId;
                $record->save();

                return $record;
            });

            return $this->redirectShowWithFlash('admin.temple-refuge-registrations.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create refuge registration', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = TempleRefugeRegistration::query()->with(['buddhist:id,full_name'])->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-refuge-registrations.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/temple-refuge-registrations/show', [
            'item' => $this->formatRecord($record),
            ...$this->formOptions(),
            'urls' => [
                'index' => route('admin.temple-refuge-registrations.index'),
                'update' => route('admin.temple-refuge-registrations.update', ['id' => $id]),
                'deleteConfirmation' => route('admin.temple-refuge-registrations.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = TempleRefugeRegistration::query()->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-refuge-registrations.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/temple-refuge-registrations/delete', [
            'item' => $this->formatRecord($record),
            'urls' => [
                'index' => route('admin.temple-refuge-registrations.index'),
                'show' => route('admin.temple-refuge-registrations.show', ['id' => $id]),
                'delete' => route('admin.temple-refuge-registrations.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function update(TempleRefugeRegistrationRequest $request, int $id): RedirectResponse
    {
        try {
            $record = TempleRefugeRegistration::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.temple-refuge-registrations.index', 'error', trans('admin.messages.notFound'));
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

            return $this->redirectShowWithFlash('admin.temple-refuge-registrations.show', $id, $flashType, $flashMessage);
        } catch (\Throwable $e) {
            Log::error('Failed to update refuge registration', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = TempleRefugeRegistration::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.temple-refuge-registrations.index', 'error', trans('admin.messages.notFound'));
            }

            DB::transaction(static function () use ($record): void {
                $record->forceFill(['updated_by' => Auth::guard('admin')->id()])->save();
                $record->delete();
            });

            return $this->redirectIndexWithFlash('admin.temple-refuge-registrations.index', 'success', trans('admin.messages.deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete refuge registration', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'buddhistOptions' => Buddhist::query()->orderBy('full_name')->limit(200)->get(['id', 'full_name'])->map(static fn (Buddhist $b): array => ['value' => (string) $b->id, 'label' => $b->full_name])->values()->all(),
            'genderOptions' => array_map(static fn (string $g): array => ['value' => $g, 'label' => ucfirst($g)], TempleRefugeRegistrationRequest::VALID_GENDERS),
            'statusOptions' => array_map(static fn (string $s): array => ['value' => $s, 'label' => ucfirst($s)], TempleRefugeRegistrationRequest::VALID_STATUSES),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatRecord(TempleRefugeRegistration $record): array
    {
        return [
            'id' => (int) $record->id,
            'slug' => $record->slug,
            'buddhist_id' => $record->buddhist_id ? (string) $record->buddhist_id : null,
            'buddhist_name' => $record->buddhist?->full_name,
            'full_name' => $record->full_name,
            'gender' => $record->gender,
            'date_of_birth' => $record->date_of_birth?->format('Y-m-d'),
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
            'urls' => [
                'show' => route('admin.temple-refuge-registrations.show', ['id' => $record->id]),
                'deleteConfirmation' => route('admin.temple-refuge-registrations.confirmDelete', ['id' => $record->id]),
            ],
        ];
    }
}
