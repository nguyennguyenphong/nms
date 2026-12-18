<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\UserSessions;

use App\Helpers\DateTimeHelper;
use App\Models\SecurityLog;
use App\Models\UserSession;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns\HandlesResourceCrud;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

class UserSessionsController extends Controller
{
    use HandlesResourceCrud;

    private const SORT_MAP = [
        'lastActivity' => 'last_activity',
        'last_activity' => 'last_activity',
        'device' => 'device',
        'isSuspicious' => 'is_suspicious',
        'createdAt' => 'created_at',
    ];

    public function index(Request $request): Response
    {
        $filters = $this->resolveBaseFilters($request, self::SORT_MAP, 'lastActivity');
        $query = UserSession::query()->with(['user:id,username,email']);
        if ($filters['search'] !== null) {
            $pattern = '%'.mb_strtolower($filters['search']).'%';
            $query->where(static function ($q) use ($pattern): void {
                $q->whereRaw('LOWER(COALESCE(ip_address, \'\')) like ?', [$pattern])
                    ->orWhereRaw('LOWER(COALESCE(device, \'\')) like ?', [$pattern])
                    ->orWhereHas('user', static fn ($u) => $u->whereRaw('LOWER(username) like ? OR LOWER(email) like ?', [$pattern, $pattern]));
            });
        }
        $query->orderBy($filters['sort_by'], $filters['sort_dir']);

        $items = $query->paginate($filters['per_page'])
            ->through(fn (UserSession $item): array => $this->formatRecord($item));

        $counts = UserSession::query()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN revoked_at IS NULL AND is_suspicious = false THEN 1 ELSE 0 END) as active_count, SUM(CASE WHEN is_suspicious = true THEN 1 ELSE 0 END) as suspicious_count')
            ->first();

        return Inertia::render('admin/user-sessions/index', [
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
                'suspicious' => (int) ($counts?->suspicious_count ?? 0),
            ],
            'urls' => [
                'index' => route('admin.user-sessions.index'),
            ],
        ]);
    }

    public function show(string $id): Response|RedirectResponse
    {
        $record = UserSession::query()->with(['user:id,username,email'])->where('id', $id)->first();
        if ($record === null) {
            return $this->redirectIndexWithFlash('admin.user-sessions.index', 'error', trans('admin.messages.notFound'));
        }

        return Inertia::render('admin/user-sessions/show', [
            'item' => $this->formatRecord($record),
            'urls' => [
                'index' => route('admin.user-sessions.index'),
                'revoke' => route('admin.user-sessions.revoke', ['id' => $id]),
                'delete' => route('admin.user-sessions.destroy', ['id' => $id]),
            ],
        ]);
    }

    public function revoke(Request $request, string $id): RedirectResponse
    {
        try {
            $record = UserSession::query()->where('id', $id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.user-sessions.index', 'error', trans('admin.messages.notFound'));
            }

            $reason = trim((string) $request->input('reason', '')) ?: 'Revoked as suspicious by administrator';

            DB::transaction(static function () use ($record, $reason, $id): void {
                $record->forceFill([
                    'is_suspicious' => true,
                    'suspicious_reason' => $reason,
                    'revoked_at' => now(),
                ])->save();

                if (Schema::hasTable('sessions')) {
                    DB::table('sessions')->where('id', $id)->delete();
                }

                if (Schema::hasTable('security_logs') && $record->user_id !== null) {
                    SecurityLog::query()->create([
                        'user_id' => $record->user_id,
                        'event_type' => 'session_revoked_suspicious',
                        'severity' => 'high',
                        'ip_address' => $record->ip_address,
                        'user_agent' => $record->user_agent,
                        'description' => 'Admin ID '.Auth::guard('admin')->id()." revoked suspicious session [{$id}]: {$reason}",
                    ]);
                }
            });

            return $this->redirectShowWithFlash('admin.user-sessions.show', $id, 'success', trans('admin.userSessions.revokedSuccess'));
        } catch (\Throwable $e) {
            Log::error('Failed to revoke user session', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    public function destroy(string $id): RedirectResponse
    {
        try {
            $record = UserSession::query()->where('id', $id)->first();
            if ($record === null) {
                return $this->redirectIndexWithFlash('admin.user-sessions.index', 'error', trans('admin.messages.notFound'));
            }

            DB::transaction(static function () use ($record, $id): void {
                if (Schema::hasTable('sessions')) {
                    DB::table('sessions')->where('id', $id)->delete();
                }
                $record->delete();
            });

            return $this->redirectIndexWithFlash('admin.user-sessions.index', 'success', trans('admin.messages.deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete user session', ['id' => $id, 'exception' => $e]);

            return $this->redirectBackWithError(trans('admin.messages.error'));
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function formatRecord(UserSession $record): array
    {
        return [
            'id' => (string) $record->id,
            'user_id' => $record->user_id ? (string) $record->user_id : null,
            'username' => $record->user?->username,
            'email' => $record->user?->email,
            'ip_address' => $record->ip_address,
            'user_agent' => $record->user_agent,
            'device' => $record->device,
            'is_suspicious' => (bool) $record->is_suspicious,
            'suspicious_reason' => $record->suspicious_reason,
            'last_activity_at' => $record->last_activity ? DateTimeHelper::formatNullableDateTime(now()->setTimestamp((int) $record->last_activity)) : null,
            'expires_at' => DateTimeHelper::formatNullableDateTime($record->expires_at),
            'revoked_at' => DateTimeHelper::formatNullableDateTime($record->revoked_at),
            'is_active' => $record->revoked_at === null && ! (bool) $record->is_suspicious,
            'created_at' => DateTimeHelper::formatNullableDateTime($record->created_at),
            'urls' => [
                'show' => route('admin.user-sessions.show', ['id' => $record->id]),
                'revoke' => route('admin.user-sessions.revoke', ['id' => $record->id]),
                'delete' => route('admin.user-sessions.destroy', ['id' => $record->id]),
            ],
        ];
    }
}
