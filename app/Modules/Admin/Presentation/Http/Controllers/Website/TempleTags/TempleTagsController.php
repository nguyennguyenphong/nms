<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleTags;

use App\Modules\Admin\Application\Services\TempleTag\TempleTagManagementService;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\TempleTags\TempleTagRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class TempleTagsController extends Controller
{
    use HandlesResourceCrud;

    public function __construct(
        private readonly TempleTagManagementService $service,
    ) {}

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, TempleTagManagementService::SORT_MAP);

        return Inertia::render('admin/temple-tags/index', [
            'items' => $this->service->paginate($filters),
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => $this->service->getStats(),
            'urls' => [
                'index' => route('admin.temple-tags.index'),
                'create' => route('admin.temple-tags.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/temple-tags/create', [
            'urls' => [
                'index' => route('admin.temple-tags.index'),
                'store' => route('admin.temple-tags.store'),
            ],
        ]);
    }

    public function store(TempleTagRequest $request): RedirectResponse
    {
        try {
            $model = $this->service->createTag($request->validated(), Auth::guard('admin')->id());

            return $this->redirectShowWithFlash('admin.temple-tags.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create temple tag', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $record = $this->service->findById($id);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.temple-tags.index', 'error', trans('admin.messages.notFound'));
        }

        $formatted = $this->service->formatRecord($record);

        return Inertia::render('admin/temple-tags/show', [
            'item' => $formatted,
            'urls' => [
                'index' => route('admin.temple-tags.index'),
                'update' => route('admin.temple-tags.update', ['id' => $id]),
                'deleteConfirmation' => $formatted['urls']['deleteConfirmation'],
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $record = $this->service->findById($id);
        $error = $this->service->resolveDeleteError($record);

        if ($error !== null || $record === null) {
            return $this->redirectIndexWithFlash('admin.temple-tags.index', 'error', $error ?? trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/temple-tags/delete', [
            'item' => $this->service->formatRecord($record),
            'urls' => [
                'index' => route('admin.temple-tags.index'),
                'show' => route('admin.temple-tags.show', ['id' => $id]),
                'delete' => route('admin.temple-tags.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function update(TempleTagRequest $request, int $id): RedirectResponse
    {
        try {
            $record = $this->service->findById($id);
            if ($record === null) {
                $response = $this->redirectIndexWithFlash('admin.temple-tags.index', 'error', trans('admin.messages.notFound'));
            } else {
                $changed = $this->service->updateTag($record, $request->validated(), Auth::guard('admin')->id());
                $type = $changed ? 'success' : 'info';
                $message = $changed ? trans('admin.messages.updated') : trans('admin.messages.noChanges');
                $response = $this->redirectShowWithFlash('admin.temple-tags.show', $id, $type, $message);
            }

            return $response;
        } catch (\Throwable $e) {
            Log::error('Failed to update temple tag', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = $this->service->findById($id);
            $error = $this->service->resolveDeleteError($record);

            if ($error !== null || $record === null) {
                $response = $this->redirectIndexWithFlash('admin.temple-tags.index', 'error', $error ?? trans('admin.messages.notFound'));
            } else {
                $this->service->deleteTag($record, Auth::guard('admin')->id());
                $response = $this->redirectIndexWithFlash('admin.temple-tags.index', 'success', trans('admin.messages.deleted'));
            }

            return $response;
        } catch (\Throwable $e) {
            Log::error('Failed to delete temple tag', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }
}
