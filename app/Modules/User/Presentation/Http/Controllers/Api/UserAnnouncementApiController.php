<?php

declare(strict_types=1);

namespace App\Modules\User\Presentation\Http\Controllers\Api;

use App\Models\User;
use App\Modules\Common\Application\Services\Announcement\UserAnnouncementService;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserAnnouncementApiController extends Controller
{
    public function __construct(
        private readonly UserAnnouncementService $service
    ) {}

    public function publicFeed(Request $request): JsonResponse
    {
        $limit = max(1, min(30, $request->integer('limit', 10)));

        return response()->json([
            'data' => $this->service->getPublicAnnouncements($limit),
        ]);
    }

    public function inbox(Request $request): JsonResponse
    {
        $user = $this->resolveAuthenticatedUser($request);
        if ($user === null) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $perPage = $request->integer('per_page', 15);
        $unreadOnly = $request->boolean('unread_only');

        return response()
            ->json($this->service->getUserInbox($user, $perPage, $unreadOnly))
            ->header('Cache-Control', 'no-store, private');
    }

    public function unreadCount(Request $request): JsonResponse
    {
        $user = $this->resolveAuthenticatedUser($request);
        if ($user === null) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        return response()
            ->json(['unread_count' => $this->service->getUnreadCount($user)])
            ->header('Cache-Control', 'no-store, private');
    }

    public function markRead(Request $request, int $id): JsonResponse
    {
        $user = $this->resolveAuthenticatedUser($request);
        if ($user === null) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        return response()->json([
            'updated' => $this->service->markAsRead($user, $id),
            'unread_count' => $this->service->getUnreadCount($user),
        ]);
    }

    public function markAllRead(Request $request): JsonResponse
    {
        $user = $this->resolveAuthenticatedUser($request);
        if ($user === null) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        return response()->json([
            'updated_count' => $this->service->markAllAsRead($user),
            'unread_count' => 0,
        ]);
    }

    public function dismiss(Request $request, int $id): JsonResponse
    {
        $user = $this->resolveAuthenticatedUser($request);
        if ($user === null) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        return response()->json([
            'dismissed' => $this->service->dismiss($user, $id),
            'unread_count' => $this->service->getUnreadCount($user),
        ]);
    }

    private function resolveAuthenticatedUser(Request $request): ?User
    {
        $user = $request->user('web') ?? $request->user('admin') ?? $request->user();

        if (! $user instanceof User || ! $user->is_active || $user->deleted_at !== null) {
            return null;
        }

        if ($user->locked_until !== null && $user->locked_until->isFuture()) {
            return null;
        }

        return $user;
    }
}
