<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\RoleMenuPermissions;

use App\Models\User;
use App\Modules\Admin\Application\Services\RoleMenuPermission\RoleMenuPermissionService;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\RoleMenuPermissions\RoleMenuPermissionRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class RoleMenuPermissionsController extends Controller
{
    use HandlesResourceCrud;

    public function __construct(
        private readonly RoleMenuPermissionService $service,
    ) {}

    public function index(Request $request): Response
    {
        $actor = $this->currentAdmin();
        $filters = $this->resolveBaseFilters($request, RoleMenuPermissionService::SORT_MAP);

        return Inertia::render('admin/role-menu-permissions/index', [
            'items' => $this->service->paginate($filters, $actor),
            'filters' => [
                'search' => $filters['search'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => $this->service->getStats($actor),
            'urls' => [
                'index' => route('admin.role-menu-permissions.index'),
                'create' => route('admin.role-menu-permissions.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/role-menu-permissions/create', [
            ...$this->service->formOptions($this->currentAdmin()),
            'urls' => [
                'index' => route('admin.role-menu-permissions.index'),
                'store' => route('admin.role-menu-permissions.store'),
            ],
        ]);
    }

    public function store(RoleMenuPermissionRequest $request): RedirectResponse
    {
        try {
            $model = $this->service->createPermission($request->validated(), Auth::guard('admin')->id());

            return $this->redirectShowWithFlash('admin.role-menu-permissions.show', $model->id, 'success', trans('admin.messages.created'));
        } catch (\Throwable $e) {
            Log::error('Failed to create role menu permission', ['exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function show(int $id): Response|RedirectResponse
    {
        $actor = $this->currentAdmin();
        $record = $this->service->findById($id);
        $error = $this->service->resolveAccessError($record, $actor);

        if ($error !== null || $record === null) {
            return $this->redirectIndexWithFlash('admin.role-menu-permissions.index', 'error', $error ?? trans('admin.messages.notFound'));
        }

        $isSuperadmin = $this->service->isSuperadmin($actor);
        $formattedItem = $this->service->formatRecord($record, $isSuperadmin, $actor);

        return Inertia::render('admin/role-menu-permissions/show', [
            'item' => $formattedItem,
            ...$this->service->formOptions($actor),
            'urls' => [
                'index' => route('admin.role-menu-permissions.index'),
                'update' => route('admin.role-menu-permissions.update', ['id' => $id]),
                'deleteConfirmation' => $formattedItem['urls']['deleteConfirmation'],
            ],
        ]);
    }

    public function confirmDelete(int $id): Response|RedirectResponse
    {
        $actor = $this->currentAdmin();
        $record = $this->service->findById($id);
        $error = $this->service->resolveDeleteError($record, $actor);

        if ($error !== null || $record === null) {
            return $this->redirectIndexWithFlash('admin.role-menu-permissions.index', 'error', $error ?? trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/role-menu-permissions/delete', [
            'item' => $this->service->formatRecord($record, $this->service->isSuperadmin($actor), $actor),
            'urls' => [
                'index' => route('admin.role-menu-permissions.index'),
                'show' => route('admin.role-menu-permissions.show', ['id' => $id]),
                'delete' => route('admin.role-menu-permissions.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function update(RoleMenuPermissionRequest $request, int $id): RedirectResponse
    {
        try {
            $validated = $request->validated();
            $record = $this->service->findById($id);
            $error = $this->service->resolveUpdateError($record, $validated, $this->currentAdmin());

            if ($error !== null || $record === null) {
                $response = $record === null
                    ? $this->redirectIndexWithFlash('admin.role-menu-permissions.index', 'error', trans('admin.messages.notFound'))
                    : $this->redirectBackWithError($error);
            } else {
                $changed = $this->service->updatePermission($record, $validated, Auth::guard('admin')->id());
                $type = $changed ? 'success' : 'info';
                $message = $changed ? trans('admin.messages.updated') : trans('admin.messages.noChanges');
                $response = $this->redirectShowWithFlash('admin.role-menu-permissions.show', $id, $type, $message);
            }

            return $response;
        } catch (\Throwable $e) {
            Log::error('Failed to update role menu permission', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $record = $this->service->findById($id);
            $error = $this->service->resolveDeleteError($record, $this->currentAdmin());

            if ($error !== null || $record === null) {
                $response = $this->redirectIndexWithFlash('admin.role-menu-permissions.index', 'error', $error ?? trans('admin.messages.notFound'));
            } else {
                $this->service->deletePermission($record, Auth::guard('admin')->id());
                $response = $this->redirectIndexWithFlash('admin.role-menu-permissions.index', 'success', trans('admin.messages.deleted'));
            }

            return $response;
        } catch (\Throwable $e) {
            Log::error('Failed to delete role menu permission', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    private function currentAdmin(): ?User
    {
        $user = Auth::guard('admin')->user();

        return $user instanceof User ? $user : null;
    }
}
