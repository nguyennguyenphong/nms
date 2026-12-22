<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleAchievements;

use App\Modules\Admin\Application\Services\TempleAchievement\TempleAchievementManagementService;
use App\Modules\Admin\Application\Services\TempleAchievement\TempleAchievementMediaHelper;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\TempleAchievements\TempleAchievementRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class TempleAchievementsController extends Controller
{
    use HandlesResourceCrud;

    public function __construct(
        private readonly TempleAchievementManagementService $service,
        private readonly TempleAchievementMediaHelper $mediaHelper,
    ) {}

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, TempleAchievementManagementService::SORT_MAP);

        return Inertia::render('admin/temple-achievements/index', [
            'items' => $this->service->paginate($filters),
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => $this->service->getStats(),
            'urls' => [
                'index' => route('admin.temple-achievements.index'),
                'create' => route('admin.temple-achievements.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/temple-achievements/create', [
            'urls' => [
                'index' => route('admin.temple-achievements.index'),
                'store' => route('admin.temple-achievements.store'),
            ],
        ]);
    }

    public function store(TempleAchievementRequest $request): RedirectResponse
    {
        try {
            $payload = $this->mediaHelper->prepareStorePayload($request);
            $model = $this->service->createAchievement($payload, Auth::guard('admin')->id());

            return $this->redirectShowWithFlash('admin.temple-achievements.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create temple achievement', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = $this->service->findById($id);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-achievements.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/temple-achievements/show', [
            'item' => $this->service->formatRecord($record),
            'urls' => [
                'index' => route('admin.temple-achievements.index'),
                'update' => route('admin.temple-achievements.update', ['id' => $id]),
                'deleteConfirmation' => route('admin.temple-achievements.confirmDelete', ['id' => $id]),
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = $this->service->findById($id);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-achievements.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/temple-achievements/delete', [
            'item' => $this->service->formatRecord($record),
            'urls' => [
                'index' => route('admin.temple-achievements.index'),
                'show' => route('admin.temple-achievements.show', ['id' => $id]),
                'delete' => route('admin.temple-achievements.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function update(TempleAchievementRequest $request, int $id): RedirectResponse
    {
        try {
            $record = $this->service->findById($id);
            if ($record === null) {
                $response = $this->redirectIndexWithFlash('admin.temple-achievements.index', 'error', trans('admin.messages.notFound'));
            } else {
                $payload = $this->mediaHelper->prepareUpdatePayload($request, $record->achievement_image);
                $changed = $this->service->updateAchievement($record, $payload, Auth::guard('admin')->id());
                $type = $changed ? 'success' : 'info';
                $message = $changed ? trans('admin.messages.updated') : trans('admin.messages.noChanges');
                $response = $this->redirectShowWithFlash('admin.temple-achievements.show', $id, $type, $message);
            }

            return $response;
        } catch (\Throwable $e) {
            Log::error('Failed to update temple achievement', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = $this->service->findById($id);
            if ($record === null) {
                $response = $this->redirectIndexWithFlash('admin.temple-achievements.index', 'error', trans('admin.messages.notFound'));
            } else {
                $this->service->deleteAchievement($record, Auth::guard('admin')->id());
                $response = $this->redirectIndexWithFlash('admin.temple-achievements.index', 'success', trans('admin.messages.deleted'));
            }

            return $response;
        } catch (\Throwable $e) {
            Log::error('Failed to delete temple achievement', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }
}
