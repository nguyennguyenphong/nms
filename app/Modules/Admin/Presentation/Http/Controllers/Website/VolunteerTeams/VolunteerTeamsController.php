<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\VolunteerTeams;

use App\Helpers\DateTimeHelper;
use App\Models\Buddhist;
use App\Models\VolunteerTeam;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\VolunteerTeams\VolunteerTeamRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class VolunteerTeamsController extends Controller
{
    use HandlesResourceCrud;

    private const SORT_MAP = [
        'teamName' => 'team_name',
        'team_name' => 'team_name',
        'isActive' => 'is_active',
        'updatedAt' => 'updated_at',
    ];

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, self::SORT_MAP);
        $query = VolunteerTeam::query()->with(['leader:id,full_name,dharma_name', 'creator:id,username', 'updater:id,username']);
        $this->applyLikeSearch($query, $filters['search'], ['team_name', 'slug', 'description']);
        $query->orderBy($filters['sort_by'], $filters['sort_dir']);

        $items = $query->paginate($filters['per_page'])
            ->through(fn (VolunteerTeam $item): array => $this->formatRecord($item));

        $counts = VolunteerTeam::query()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_active = true THEN 1 ELSE 0 END) as active_count')
            ->first();

        return Inertia::render('admin/volunteer-teams/index', [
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
                'index' => route('admin.volunteer-teams.index'),
                'create' => route('admin.volunteer-teams.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/volunteer-teams/create', [
            'leaderOptions' => $this->getLeaderOptions(),
            'urls' => [
                'index' => route('admin.volunteer-teams.index'),
                'store' => route('admin.volunteer-teams.store'),
            ],
        ]);
    }

    public function store(VolunteerTeamRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $adminId = Auth::guard('admin')->id();

            $model = DB::transaction(function () use ($data, $adminId): VolunteerTeam {
                $trashed = VolunteerTeam::withTrashed()->where('slug', $data['slug'])->whereNotNull('deleted_at')->first();
                $record = $trashed ?? new VolunteerTeam;
                if ($trashed !== null) {
                    $trashed->restore();
                } else {
                    $record->created_by = $adminId;
                }
                $record->fill($data);
                $record->updated_by = $adminId;
                $record->save();

                return $record;
            });

            return $this->redirectShowWithFlash('admin.volunteer-teams.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create volunteer team', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = VolunteerTeam::query()->with(['leader:id,full_name,dharma_name', 'creator:id,username', 'updater:id,username'])->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.volunteer-teams.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/volunteer-teams/show', [
            'item' => $this->formatRecord($record),
            'leaderOptions' => $this->getLeaderOptions(),
            'urls' => [
                'index' => route('admin.volunteer-teams.index'),
                'update' => route('admin.volunteer-teams.update', ['id' => $id]),
                'deleteConfirmation' => route('admin.volunteer-teams.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = VolunteerTeam::query()->whereKey($id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.volunteer-teams.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/volunteer-teams/delete', [
            'item' => $this->formatRecord($record),
            'urls' => [
                'index' => route('admin.volunteer-teams.index'),
                'show' => route('admin.volunteer-teams.show', ['id' => $id]),
                'delete' => route('admin.volunteer-teams.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function update(VolunteerTeamRequest $request, int $id): RedirectResponse
    {
        try {
            $record = VolunteerTeam::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.volunteer-teams.index', 'error', trans('admin.messages.notFound'));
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

            return $this->redirectShowWithFlash('admin.volunteer-teams.show', $id, $flashType, $flashMessage);
        } catch (\Throwable $e) {
            Log::error('Failed to update volunteer team', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = VolunteerTeam::query()->whereKey($id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.volunteer-teams.index', 'error', trans('admin.messages.notFound'));
            }

            DB::transaction(static function () use ($record): void {
                $record->forceFill(['updated_by' => Auth::guard('admin')->id()])->save();
                $record->delete();
            });

            return $this->redirectIndexWithFlash('admin.volunteer-teams.index', 'success', trans('admin.messages.deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete volunteer team', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private function getLeaderOptions(): array
    {
        return Buddhist::query()
            ->orderBy('full_name')
            ->limit(200)
            ->get(['id', 'full_name', 'dharma_name'])
            ->map(static fn (Buddhist $b): array => [
                'value' => (string) $b->id,
                'label' => $b->dharma_name ? "{$b->full_name} ({$b->dharma_name})" : $b->full_name,
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function formatRecord(VolunteerTeam $record): array
    {
        return [
            'id' => (int) $record->id,
            'slug' => $record->slug,
            'team_name' => $record->team_name,
            'description' => $record->description,
            'leader_id' => $record->leader_id ? (string) $record->leader_id : null,
            'leader_name' => $record->leader?->full_name,
            'is_active' => (bool) $record->is_active,
            'created_at' => DateTimeHelper::formatNullableDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatNullableDateTime($record->updated_at),
            'urls' => [
                'show' => route('admin.volunteer-teams.show', ['id' => $record->id]),
                'deleteConfirmation' => route('admin.volunteer-teams.confirmDelete', ['id' => $record->id]),
            ],
        ];
    }
}
