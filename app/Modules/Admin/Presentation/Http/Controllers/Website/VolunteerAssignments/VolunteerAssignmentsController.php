<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\VolunteerAssignments;

use App\Helpers\DateTimeHelper;
use App\Models\Buddhist;
use App\Models\TempleEvent;
use App\Models\VolunteerAssignment;
use App\Models\VolunteerTeam;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\VolunteerAssignments\VolunteerAssignmentRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class VolunteerAssignmentsController extends Controller
{
    use HandlesResourceCrud;

    private const SORT_MAP = [
        'taskDescription' => 'task_description',
        'shiftStart' => 'shift_start',
        'status' => 'status',
        'updatedAt' => 'updated_at',
    ];

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, self::SORT_MAP, 'shiftStart');
        $query = VolunteerAssignment::query()->with(['team:id,team_name', 'event:id,title', 'buddhist:id,full_name']);
        $this->applyLikeSearch($query, $filters['search'], ['task_description', 'status', 'slug']);
        $query->orderBy($filters['sort_by'], $filters['sort_dir']);

        $items = $query->paginate($filters['per_page'])
            ->through(fn (VolunteerAssignment $item): array => $this->formatRecord($item));

        $counts = VolunteerAssignment::query()
            ->selectRaw("COUNT(*) as total, SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count, SUM(CASE WHEN status = 'assigned' THEN 1 ELSE 0 END) as assigned_count")
            ->first();

        return Inertia::render('admin/volunteer-assignments/index', [
            'items' => $items,
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => [
                'total' => (int) ($counts?->total ?? 0),
                'assigned' => (int) ($counts?->assigned_count ?? 0),
                'completed' => (int) ($counts?->completed_count ?? 0),
            ],
            'urls' => [
                'index' => route('admin.volunteer-assignments.index'),
                'create' => route('admin.volunteer-assignments.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/volunteer-assignments/create', [
            ...$this->formOptions(),
            'urls' => [
                'index' => route('admin.volunteer-assignments.index'),
                'store' => route('admin.volunteer-assignments.store'),
            ],
        ]);
    }

    public function store(VolunteerAssignmentRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $adminId = Auth::guard('admin')->id();

            $model = DB::transaction(static function () use ($data, $adminId): VolunteerAssignment {
                $record = new VolunteerAssignment($data);
                $record->created_by = $adminId;
                $record->updated_by = $adminId;
                $record->save();

                return $record;
            });

            return $this->redirectShowWithFlash('admin.volunteer-assignments.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create volunteer assignment', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = VolunteerAssignment::query()->with(['team:id,team_name', 'event:id,title', 'buddhist:id,full_name'])->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.volunteer-assignments.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/volunteer-assignments/show', [
            'item' => $this->formatRecord($record),
            ...$this->formOptions(),
            'urls' => [
                'index' => route('admin.volunteer-assignments.index'),
                'update' => route('admin.volunteer-assignments.update', ['id' => $id]),
                'deleteConfirmation' => route('admin.volunteer-assignments.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = VolunteerAssignment::query()->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.volunteer-assignments.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/volunteer-assignments/delete', [
            'item' => $this->formatRecord($record),
            'urls' => [
                'index' => route('admin.volunteer-assignments.index'),
                'show' => route('admin.volunteer-assignments.show', ['id' => $id]),
                'delete' => route('admin.volunteer-assignments.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function update(VolunteerAssignmentRequest $request, int $id): RedirectResponse
    {
        try {
            $record = VolunteerAssignment::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.volunteer-assignments.index', 'error', trans('admin.messages.notFound'));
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

            return $this->redirectShowWithFlash('admin.volunteer-assignments.show', $id, $flashType, $flashMessage);
        } catch (\Throwable $e) {
            Log::error('Failed to update volunteer assignment', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = VolunteerAssignment::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.volunteer-assignments.index', 'error', trans('admin.messages.notFound'));
            }

            DB::transaction(static function () use ($record): void {
                $record->forceFill(['updated_by' => Auth::guard('admin')->id()])->save();
                $record->delete();
            });

            return $this->redirectIndexWithFlash('admin.volunteer-assignments.index', 'success', trans('admin.messages.deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete volunteer assignment', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'teamOptions' => VolunteerTeam::query()->orderBy('team_name')->get(['id', 'team_name'])->map(static fn (VolunteerTeam $t): array => ['value' => (string) $t->id, 'label' => $t->team_name])->values()->all(),
            'eventOptions' => TempleEvent::query()->orderByDesc('id')->limit(100)->get(['id', 'title'])->map(static fn (TempleEvent $e): array => ['value' => (string) $e->id, 'label' => $e->title])->values()->all(),
            'buddhistOptions' => Buddhist::query()->orderBy('full_name')->limit(200)->get(['id', 'full_name'])->map(static fn (Buddhist $b): array => ['value' => (string) $b->id, 'label' => $b->full_name])->values()->all(),
            'statusOptions' => array_map(static fn (string $s): array => ['value' => $s, 'label' => ucfirst(str_replace('_', ' ', $s))], VolunteerAssignmentRequest::VALID_STATUSES),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatRecord(VolunteerAssignment $record): array
    {
        return [
            'id' => (int) $record->id,
            'slug' => $record->slug,
            'team_id' => (string) $record->team_id,
            'team_name' => $record->team?->team_name,
            'event_id' => $record->event_id ? (string) $record->event_id : null,
            'event_title' => $record->event?->title,
            'buddhist_id' => (string) $record->buddhist_id,
            'buddhist_name' => $record->buddhist?->full_name,
            'task_description' => $record->task_description,
            'shift_start' => $record->shift_start?->format('Y-m-d H:i:s'),
            'shift_start_formatted' => DateTimeHelper::formatNullableDateTime($record->shift_start),
            'shift_end' => $record->shift_end?->format('Y-m-d H:i:s'),
            'shift_end_formatted' => DateTimeHelper::formatNullableDateTime($record->shift_end),
            'status' => $record->status,
            'created_at' => DateTimeHelper::formatNullableDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($record->updated_at),
            'urls' => [
                'show' => route('admin.volunteer-assignments.show', ['id' => $record->id]),
                'deleteConfirmation' => route('admin.volunteer-assignments.confirmDelete', ['id' => $record->id]),
            ],
        ];
    }
}
