<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\VolunteerTeamMembers;

use App\Helpers\DateTimeHelper;
use App\Models\Buddhist;
use App\Models\VolunteerTeam;
use App\Models\VolunteerTeamMember;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\VolunteerTeamMembers\VolunteerTeamMemberRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class VolunteerTeamMembersController extends Controller
{
    use HandlesResourceCrud;

    private const SORT_MAP = [
        'joinedAt' => 'joined_at',
        'joined_at' => 'joined_at',
        'isActive' => 'is_active',
        'updatedAt' => 'updated_at',
    ];

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, self::SORT_MAP, 'joinedAt');
        $query = VolunteerTeamMember::query()->with(['team:id,team_name', 'buddhist:id,full_name,dharma_name']);
        if ($filters['search'] !== null) {
            $pattern = '%'.mb_strtolower($filters['search']).'%';
            $query->where(static function ($q) use ($pattern): void {
                $q->whereHas('team', static fn ($t) => $t->whereRaw('LOWER(team_name) like ?', [$pattern]))
                    ->orWhereHas('buddhist', static fn ($b) => $b->whereRaw('LOWER(full_name) like ?', [$pattern]));
            });
        }
        $query->orderBy($filters['sort_by'], $filters['sort_dir']);

        $items = $query->paginate($filters['per_page'])
            ->through(fn (VolunteerTeamMember $item): array => $this->formatRecord($item));

        $counts = VolunteerTeamMember::query()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_active = true THEN 1 ELSE 0 END) as active_count')
            ->first();

        return Inertia::render('admin/volunteer-team-members/index', [
            'items' => $items,
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => [
                'total' => (int) ($counts?->total ?? 0),
                'active' => (int) ($counts?->active_count ?? 0),
                'inactive' => (int) (($counts?->total ?? 0) - ($counts?->active_count ?? 0)),
            ],
            'urls' => [
                'index' => route('admin.volunteer-team-members.index'),
                'create' => route('admin.volunteer-team-members.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/volunteer-team-members/create', [
            ...$this->formOptions(),
            'urls' => [
                'index' => route('admin.volunteer-team-members.index'),
                'store' => route('admin.volunteer-team-members.store'),
            ],
        ]);
    }

    public function store(VolunteerTeamMemberRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $adminId = Auth::guard('admin')->id();

            $model = DB::transaction(static function () use ($data, $adminId): VolunteerTeamMember {
                $record = new VolunteerTeamMember($data);
                $record->created_by = $adminId;
                $record->updated_by = $adminId;
                $record->save();

                return $record;
            });

            return $this->redirectShowWithFlash('admin.volunteer-team-members.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to add volunteer team member', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = VolunteerTeamMember::query()->with(['team:id,team_name', 'buddhist:id,full_name,dharma_name'])->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.volunteer-team-members.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/volunteer-team-members/show', [
            'item' => $this->formatRecord($record),
            ...$this->formOptions(),
            'urls' => [
                'index' => route('admin.volunteer-team-members.index'),
                'update' => route('admin.volunteer-team-members.update', ['id' => $id]),
                'deleteConfirmation' => route('admin.volunteer-team-members.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = VolunteerTeamMember::query()->with(['team:id,team_name', 'buddhist:id,full_name'])->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.volunteer-team-members.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/volunteer-team-members/delete', [
            'item' => $this->formatRecord($record),
            'urls' => [
                'index' => route('admin.volunteer-team-members.index'),
                'show' => route('admin.volunteer-team-members.show', ['id' => $id]),
                'delete' => route('admin.volunteer-team-members.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function update(VolunteerTeamMemberRequest $request, int $id): RedirectResponse
    {
        try {
            $record = VolunteerTeamMember::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.volunteer-team-members.index', 'error', trans('admin.messages.notFound'));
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

            return $this->redirectShowWithFlash('admin.volunteer-team-members.show', $id, $flashType, $flashMessage);
        } catch (\Throwable $e) {
            Log::error('Failed to update volunteer team member', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = VolunteerTeamMember::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.volunteer-team-members.index', 'error', trans('admin.messages.notFound'));
            }

            DB::transaction(static function () use ($record): void {
                $record->delete();
            });

            return $this->redirectIndexWithFlash('admin.volunteer-team-members.index', 'success', trans('admin.messages.deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete volunteer team member', ['id' => $id, 'exception' => $e]);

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
            'buddhistOptions' => Buddhist::query()->orderBy('full_name')->limit(200)->get(['id', 'full_name', 'dharma_name'])->map(static fn (Buddhist $b): array => ['value' => (string) $b->id, 'label' => $b->dharma_name ? "{$b->full_name} ({$b->dharma_name})" : $b->full_name])->values()->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatRecord(VolunteerTeamMember $record): array
    {
        return [
            'id' => (int) $record->id,
            'team_id' => (string) $record->team_id,
            'team_name' => $record->team?->team_name,
            'buddhist_id' => (string) $record->buddhist_id,
            'buddhist_name' => $record->buddhist?->full_name,
            'joined_at' => $record->joined_at?->format('Y-m-d'),
            'joined_at_formatted' => DateTimeHelper::formatNullableDate($record->joined_at),
            'left_at' => $record->left_at?->format('Y-m-d'),
            'left_at_formatted' => DateTimeHelper::formatNullableDate($record->left_at),
            'is_active' => (bool) $record->is_active,
            'created_at' => DateTimeHelper::formatNullableDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($record->updated_at),
            'urls' => [
                'show' => route('admin.volunteer-team-members.show', ['id' => $record->id]),
                'deleteConfirmation' => route('admin.volunteer-team-members.confirmDelete', ['id' => $record->id]),
            ],
        ];
    }
}
