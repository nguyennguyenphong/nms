<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\UserSessions;

use App\Modules\Admin\Application\Services\UserSession\UserSessionManagementService;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Admin\Presentation\Http\Requests\UserSessions\RevokeUserSessionRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class UserSessionsController extends Controller
{
    use HandlesResourceCrud;

    public function __construct(
        private readonly UserSessionManagementService $service,
    ) {}

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, UserSessionManagementService::SORT_MAP, 'lastActivityAt');
        $statusFilter = $request->filled('status') ? trim((string) $request->input('status')) : null;
        $currentSessionId = $request->hasSession() ? $request->session()->getId() : null;

        return Inertia::render('admin/user-sessions/index', [
            'items' => $this->service->paginate($filters, $statusFilter, $currentSessionId),
            'filters' => [
                'search' => $filters['search'],
                'status' => $statusFilter,
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'stats' => $this->service->getStats(),
            'urls' => [
                'index' => route('admin.user-sessions.index'),
            ],
        ]);
    }

    public function show(Request $request, string $id): Response|RedirectResponse
    {
        $record = $this->service->findById($id);
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.user-sessions.index', 'error', trans('admin.messages.notFound'));
        }

        $currentSessionId = $request->hasSession() ? $request->session()->getId() : null;

        return Inertia::render('admin/user-sessions/show', [
            'item' => $this->service->formatRecord($record, $currentSessionId),
            'urls' => [
                'index' => route('admin.user-sessions.index'),
                'revoke' => route('admin.user-sessions.revoke', ['id' => $id]),
                'revokeAll' => $record->user_id !== null
                    ? route('admin.user-sessions.revokeAllForUser', ['userId' => $record->user_id])
                    : null,
                'delete' => route('admin.user-sessions.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function revoke(RevokeUserSessionRequest $request, string $id): RedirectResponse
    {
        try {
            $record = $this->service->findById($id);
            if ($record === null) {
                $response = $this->redirectIndexWithFlash('admin.user-sessions.index', 'error', trans('admin.messages.notFound'));
            } else {
                $this->service->revokeSession($record, Auth::guard('admin')->id(), $request->validated('reason'));
                $response = $this->redirectShowWithFlash('admin.user-sessions.show', $id, 'success', trans('admin.userSessions.revokedSuccess'));
            }

            return $response;
        } catch (\Throwable $e) {
            Log::error('Failed to revoke user session', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function revokeAllForUser(RevokeUserSessionRequest $request, int $userId): RedirectResponse
    {
        try {
            $count = $this->service->revokeAllForUser($userId, Auth::guard('admin')->id(), $request->validated('reason'));

            return $this->redirectIndexWithFlash(
                'admin.user-sessions.index',
                'success',
                trans('admin.userSessions.revokedAllSuccess', ['count' => $count])
            );
        } catch (\Throwable $e) {
            Log::error('Failed to revoke all sessions for user', ['user_id' => $userId, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(string $id): RedirectResponse
    {
        try {
            $record = $this->service->findById($id);
            if ($record === null) {
                $response = $this->redirectIndexWithFlash('admin.user-sessions.index', 'error', trans('admin.messages.notFound'));
            } else {
                $this->service->deleteSession($record);
                $response = $this->redirectIndexWithFlash('admin.user-sessions.index', 'success', trans('admin.messages.deleted'));
            }

            return $response;
        } catch (\Throwable $e) {
            Log::error('Failed to delete user session', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }
}
