<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\VolunteerTeamMembers;

use App\Modules\Admin\Application\Services\VolunteerTeamMember\VolunteerTeamMemberExcelExportService;
use App\Modules\Admin\Application\Services\VolunteerTeamMember\VolunteerTeamMemberManagementService;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\VolunteerTeamMembers\VolunteerTeamMemberRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class VolunteerTeamMembersController extends Controller
{
    use HandlesResourceCrud;

    private const SORT_MAP = [
        'joinedAt' => 'joined_at',
        'joined_at' => 'joined_at',
        'leftAt' => 'left_at',
        'isActive' => 'is_active',
        'updatedAt' => 'updated_at',
    ];

    public function __construct(
        private readonly VolunteerTeamMemberManagementService $service,
        private readonly VolunteerTeamMemberExcelExportService $excelExportService,
    ) {}

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, self::SORT_MAP);

        return Inertia::render('admin/volunteer-team-members/index', [
            'items' => $this->service->paginate($filters),
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => $this->service->getStats(),
            'urls' => [
                'index' => route('admin.volunteer-team-members.index'),
                'create' => route('admin.volunteer-team-members.create'),
                'exportExcel' => route('admin.volunteer-team-members.exportExcel'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/volunteer-team-members/create', [
            'teamOptions' => $this->service->searchSelectOptions('teams'),
            'buddhistOptions' => $this->service->searchSelectOptions('buddhists'),
            'urls' => [
                'index' => route('admin.volunteer-team-members.index'),
                'store' => route('admin.volunteer-team-members.store'),
                'selectOptions' => route('admin.volunteer-team-members.selectOptions'),
            ],
        ]);
    }

    public function store(VolunteerTeamMemberRequest $request): RedirectResponse
    {
        try {
            $model = $this->service->create($request->validated(), Auth::guard('admin')->id());

            return $this->redirectShowWithFlash('admin.volunteer-team-members.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create volunteer team member', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = $this->service->findById($id);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.volunteer-team-members.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/volunteer-team-members/show', [
            'item' => $this->service->formatRecord($record),
            'teamOptions' => $this->service->searchSelectOptions('teams', '', $record->team_id),
            'buddhistOptions' => $this->service->searchSelectOptions('buddhists', '', $record->buddhist_id),
            'urls' => [
                'index' => route('admin.volunteer-team-members.index'),
                'update' => route('admin.volunteer-team-members.update', ['id' => $id]),
                'selectOptions' => route('admin.volunteer-team-members.selectOptions'),
                'deleteConfirmation' => route('admin.volunteer-team-members.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = $this->service->findById($id);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.volunteer-team-members.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/volunteer-team-members/delete', [
            'item' => $this->service->formatRecord($record),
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
            $record = $this->service->findById($id);
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.volunteer-team-members.index', 'error', trans('admin.messages.notFound'));
            }

            $changed = $this->service->update($record, $request->validated(), Auth::guard('admin')->id());
            $flashType = $changed ? 'success' : 'info';
            $flashMessage = $changed ? trans('admin.messages.updated') : trans('admin.messages.noChanges');

            return $this->redirectShowWithFlash('admin.volunteer-team-members.show', $id, $flashType, $flashMessage);
        } catch (\Throwable $e) {
            Log::error('Failed to update volunteer team member', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = $this->service->findById($id);
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.volunteer-team-members.index', 'error', trans('admin.messages.notFound'));
            }

            $this->service->delete($record);

            return $this->redirectIndexWithFlash('admin.volunteer-team-members.index', 'success', trans('admin.messages.deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete volunteer team member', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function selectOptions(Request $request): JsonResponse
    {
        $type = $request->string('type')->toString() === 'teams' ? 'teams' : 'buddhists';

        return response()->json([
            'data' => $this->service->searchSelectOptions($type, $request->string('search')->toString()),
        ]);
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $filters = $this->resolveBaseFilters($request, self::SORT_MAP);
        $teamId = $request->filled('team_id') ? $request->integer('team_id') : null;

        return $this->excelExportService->export($filters, $teamId);
    }
}
