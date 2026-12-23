<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\VolunteerAssignments;

use App\Modules\Admin\Application\Services\VolunteerAssignment\VolunteerAssignmentManagementService;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\VolunteerAssignments\VolunteerAssignmentRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class VolunteerAssignmentsController extends Controller
{
    use HandlesResourceCrud;

    private const SORT_MAP = [
        'taskDescription' => 'task_description',
        'shiftStart' => 'shift_start',
        'shiftEnd' => 'shift_end',
        'status' => 'status',
        'updatedAt' => 'updated_at',
    ];

    public function __construct(
        private readonly VolunteerAssignmentManagementService $service
    ) {}

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, self::SORT_MAP);

        return Inertia::render('admin/volunteer-assignments/index', [
            'items' => $this->service->paginate($filters),
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => $this->service->getStats(),
            'urls' => [
                'index' => route('admin.volunteer-assignments.index'),
                'create' => route('admin.volunteer-assignments.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/volunteer-assignments/create', [
            'teamOptions' => $this->service->searchSelectOptions('teams'),
            'eventOptions' => $this->service->searchSelectOptions('events'),
            'buddhistOptions' => $this->service->searchSelectOptions('buddhists'),
            'statusOptions' => $this->service->getStatusOptions(),
            'urls' => [
                'index' => route('admin.volunteer-assignments.index'),
                'store' => route('admin.volunteer-assignments.store'),
                'selectOptions' => route('admin.volunteer-assignments.selectOptions'),
            ],
        ]);
    }

    public function store(VolunteerAssignmentRequest $request): RedirectResponse
    {
        try {
            $model = $this->service->create($request->validated(), Auth::guard('admin')->id());

            return $this->redirectShowWithFlash('admin.volunteer-assignments.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create volunteer assignment', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = $this->service->findById($id);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.volunteer-assignments.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/volunteer-assignments/show', [
            'item' => $this->service->formatRecord($record),
            'teamOptions' => $this->service->searchSelectOptions('teams', '', $record->team_id),
            'eventOptions' => $this->service->searchSelectOptions('events', '', $record->event_id),
            'buddhistOptions' => $this->service->searchSelectOptions('buddhists', '', $record->buddhist_id),
            'statusOptions' => $this->service->getStatusOptions(),
            'urls' => [
                'index' => route('admin.volunteer-assignments.index'),
                'update' => route('admin.volunteer-assignments.update', ['id' => $id]),
                'selectOptions' => route('admin.volunteer-assignments.selectOptions'),
                'deleteConfirmation' => route('admin.volunteer-assignments.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = $this->service->findById($id);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.volunteer-assignments.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/volunteer-assignments/delete', [
            'item' => $this->service->formatRecord($record),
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
            $record = $this->service->findById($id);
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.volunteer-assignments.index', 'error', trans('admin.messages.notFound'));
            }

            $changed = $this->service->update($record, $request->validated(), Auth::guard('admin')->id());
            $flashType = $changed ? 'success' : 'info';
            $flashMessage = $changed ? trans('admin.messages.updated') : trans('admin.messages.noChanges');

            return $this->redirectShowWithFlash('admin.volunteer-assignments.show', $id, $flashType, $flashMessage);
        } catch (\Throwable $e) {
            Log::error('Failed to update volunteer assignment', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = $this->service->findById($id);
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.volunteer-assignments.index', 'error', trans('admin.messages.notFound'));
            }

            $this->service->delete($record, Auth::guard('admin')->id());

            return $this->redirectIndexWithFlash('admin.volunteer-assignments.index', 'success', trans('admin.messages.deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete volunteer assignment', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function selectOptions(Request $request): JsonResponse
    {
        $rawType = $request->string('type')->toString();
        $type = in_array($rawType, ['teams', 'events', 'buddhists'], true) ? $rawType : 'buddhists';
        $teamId = $request->filled('team_id') ? $request->integer('team_id') : null;

        return response()->json([
            'data' => $this->service->searchSelectOptions($type, $request->string('search')->toString(), null, $teamId),
        ]);
    }
}
