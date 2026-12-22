<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleWebAnnouncements;

use App\Modules\Admin\Application\Services\TempleWebAnnouncement\TempleWebAnnouncementManagementService;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\TempleWebAnnouncements\TempleWebAnnouncementRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class TempleWebAnnouncementsController extends Controller
{
    use HandlesResourceCrud;

    private const SORT_MAP = [
        'title' => 'title',
        'announcementType' => 'announcement_type',
        'audienceType' => 'audience_type',
        'priority' => 'priority',
        'status' => 'status',
        'isPinned' => 'is_pinned',
        'updatedAt' => 'updated_at',
    ];

    public function __construct(
        private readonly TempleWebAnnouncementManagementService $service
    ) {}

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, self::SORT_MAP);
        $filters['status'] = trim((string) $request->input('status', ''));
        $filters['audience_type'] = trim((string) $request->input('audienceType', ''));
        $filters['announcement_type'] = trim((string) $request->input('announcementType', ''));

        $options = $this->service->getFormOptions();

        return Inertia::render('admin/temple-web-announcements/index', [
            'items' => $this->service->paginate($filters),
            'filters' => [
                'search' => $filters['search'],
                'status' => $filters['status'],
                'audienceType' => $filters['audience_type'],
                'announcementType' => $filters['announcement_type'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => $this->service->getStats(),
            'statusOptions' => $options['statusOptions'],
            'audienceTypeOptions' => $options['audienceTypeOptions'],
            'announcementTypeOptions' => $options['announcementTypeOptions'],
            'urls' => [
                'index' => route('admin.temple-web-announcements.index'),
                'create' => route('admin.temple-web-announcements.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/temple-web-announcements/create', [
            ...$this->service->getFormOptions(),
            'urls' => [
                'index' => route('admin.temple-web-announcements.index'),
                'store' => route('admin.temple-web-announcements.store'),
                'audienceOptions' => route('admin.temple-web-announcements.audienceOptions'),
            ],
        ]);
    }

    public function store(TempleWebAnnouncementRequest $request): RedirectResponse
    {
        try {
            $model = $this->service->create($request->validated(), Auth::guard('admin')->id());

            return $this->redirectShowWithFlash(
                'admin.temple-web-announcements.show',
                $model->id,
                'success',
                trans('admin.messages.created')
            );
        } catch (\Throwable $e) {
            Log::error('Failed to create announcement', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = $this->service->findById($id);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-web-announcements.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/temple-web-announcements/show', [
            'item' => $this->service->formatRecord($record),
            ...$this->service->getFormOptions($record),
            'urls' => [
                'index' => route('admin.temple-web-announcements.index'),
                'update' => route('admin.temple-web-announcements.update', ['id' => $id]),
                'dispatch' => route('admin.temple-web-announcements.dispatch', ['id' => $id]),
                'audienceOptions' => route('admin.temple-web-announcements.audienceOptions'),
                'deleteConfirmation' => route('admin.temple-web-announcements.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = $this->service->findById($id);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-web-announcements.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/temple-web-announcements/delete', [
            'item' => $this->service->formatRecord($record),
            'urls' => [
                'index' => route('admin.temple-web-announcements.index'),
                'show' => route('admin.temple-web-announcements.show', ['id' => $id]),
                'delete' => route('admin.temple-web-announcements.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function update(TempleWebAnnouncementRequest $request, int $id): RedirectResponse
    {
        try {
            $record = $this->service->findById($id);
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.temple-web-announcements.index', 'error', trans('admin.messages.notFound'));
            }

            $changed = $this->service->update($record, $request->validated(), Auth::guard('admin')->id());
            $flashType = $changed ? 'success' : 'info';
            $flashMessage = $changed ? trans('admin.messages.updated') : trans('admin.messages.noChanges');

            return $this->redirectShowWithFlash('admin.temple-web-announcements.show', $id, $flashType, $flashMessage);
        } catch (\Throwable $e) {
            Log::error('Failed to update announcement', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function dispatch(int $id): RedirectResponse
    {
        try {
            $record = $this->service->findById($id);
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.temple-web-announcements.index', 'error', trans('admin.messages.notFound'));
            }

            $this->service->dispatchNow($record);

            return $this->redirectShowWithFlash(
                'admin.temple-web-announcements.show',
                $id,
                'success',
                trans('admin.templeWebAnnouncements.dispatchedSuccess')
            );
        } catch (\Throwable $e) {
            Log::error('Failed to dispatch announcement', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function audienceOptions(Request $request): JsonResponse
    {
        $type = $request->string('type')->toString() === 'roles' ? 'roles' : 'users';
        $search = $request->string('search')->toString();

        return response()->json([
            'data' => $this->service->searchAudienceOptions($type, $search),
        ]);
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = $this->service->findById($id);
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.temple-web-announcements.index', 'error', trans('admin.messages.notFound'));
            }

            $this->service->delete($record, Auth::guard('admin')->id());

            return $this->redirectIndexWithFlash('admin.temple-web-announcements.index', 'success', trans('admin.messages.deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete announcement', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }
}
