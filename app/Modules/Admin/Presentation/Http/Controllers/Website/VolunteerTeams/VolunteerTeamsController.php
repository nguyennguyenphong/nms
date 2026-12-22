<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\VolunteerTeams;

use App\Modules\Admin\Application\Services\VolunteerTeam\VolunteerTeamManagementService;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\VolunteerTeams\VolunteerTeamRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class VolunteerTeamsController extends Controller
{
    use HandlesResourceCrud;

    private const SORT_MAP = [
        'teamName' => 'team_name',
        'team_name' => 'team_name',
        'slug' => 'slug',
        'isActive' => 'is_active',
        'updatedAt' => 'updated_at',
    ];

    public function __construct(
        private readonly VolunteerTeamManagementService $service
    ) {}

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, self::SORT_MAP);

        return Inertia::render('admin/volunteer-teams/index', [
            'items' => $this->service->paginate($filters),
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => $this->service->getStats(),
            'urls' => [
                'index' => route('admin.volunteer-teams.index'),
                'create' => route('admin.volunteer-teams.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/volunteer-teams/create', [
            'leaderOptions' => $this->service->searchLeaderOptions(),
            'urls' => [
                'index' => route('admin.volunteer-teams.index'),
                'store' => route('admin.volunteer-teams.store'),
                'leaderOptions' => route('admin.volunteer-teams.leaderOptions'),
            ],
        ]);
    }

    public function store(VolunteerTeamRequest $request): RedirectResponse
    {
        try {
            $model = $this->service->create($request->validated(), Auth::guard('admin')->id());

            return $this->redirectShowWithFlash('admin.volunteer-teams.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create volunteer team', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = $this->service->findById($id);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.volunteer-teams.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/volunteer-teams/show', [
            'item' => $this->service->formatRecord($record),
            'leaderOptions' => $this->service->searchLeaderOptions('', $record->leader_id),
            'urls' => [
                'index' => route('admin.volunteer-teams.index'),
                'update' => route('admin.volunteer-teams.update', ['id' => $id]),
                'leaderOptions' => route('admin.volunteer-teams.leaderOptions'),
                'deleteConfirmation' => route('admin.volunteer-teams.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = $this->service->findById($id);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.volunteer-teams.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/volunteer-teams/delete', [
            'item' => $this->service->formatRecord($record),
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
            $record = $this->service->findById($id);
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.volunteer-teams.index', 'error', trans('admin.messages.notFound'));
            }

            $changed = $this->service->update($record, $request->validated(), Auth::guard('admin')->id());
            $flashType = $changed ? 'success' : 'info';
            $flashMessage = $changed ? trans('admin.messages.updated') : trans('admin.messages.noChanges');

            return $this->redirectShowWithFlash('admin.volunteer-teams.show', $id, $flashType, $flashMessage);
        } catch (\Throwable $e) {
            Log::error('Failed to update volunteer team', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = $this->service->findById($id);
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.volunteer-teams.index', 'error', trans('admin.messages.notFound'));
            }

            $this->service->delete($record, Auth::guard('admin')->id());

            return $this->redirectIndexWithFlash('admin.volunteer-teams.index', 'success', trans('admin.messages.deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete volunteer team', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function leaderOptions(Request $request): JsonResponse
    {
        return response()->json([
            'data' => $this->service->searchLeaderOptions($request->string('search')->toString()),
        ]);
    }
}
