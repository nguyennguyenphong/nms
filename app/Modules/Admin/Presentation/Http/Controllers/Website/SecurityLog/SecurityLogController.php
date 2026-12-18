<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\SecurityLog;

use App\Helpers\DateTimeHelper;
use App\Models\SecurityLog;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Read-only controller for observing and auditing Security Logs.
 */
class SecurityLogController extends Controller
{
    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    private const SORT_COLUMN_MAP = [
        'id' => 'id',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'eventType' => 'event_type',
        'event_type' => 'event_type',
        'severity' => 'severity',
        'status' => 'status',
        'durationMs' => 'duration_ms',
        'duration_ms' => 'duration_ms',
    ];

    public function index(Request $request): Response
    {
        $filters = $this->resolveFilters($request);

        $query = SecurityLog::query()
            ->select([
                'id',
                'user_id',
                'target_account',
                'username_snapshot',
                'role_code_snapshot',
                'module',
                'subsystem',
                'event_type',
                'action',
                'table_name',
                'record_id',
                'target_summary',
                'description',
                'location',
                'ip_address',
                'client_type',
                'request_id',
                'method',
                'status_code',
                'duration_ms',
                'status',
                'severity',
                'created_at',
            ]);

        if ($filters['search'] !== null) {
            $search = $filters['search'];
            if (ctype_digit($search)) {
                $numeric = (int) $search;
                $query->where(static function ($subQuery) use ($numeric, $search): void {
                    $subQuery->where('id', $numeric)
                        ->orWhere('record_id', $numeric)
                        ->orWhere('request_id', $search);
                });
            } else {
                $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
                $likePattern = '%'.mb_strtolower($escaped).'%';

                $query->where(static function ($subQuery) use ($likePattern): void {
                    $subQuery->whereRaw('LOWER(COALESCE(target_account, \'\')) like ?', [$likePattern])
                        ->orWhereRaw('LOWER(COALESCE(username_snapshot, \'\')) like ?', [$likePattern])
                        ->orWhereRaw('LOWER(event_type) like ?', [$likePattern])
                        ->orWhereRaw('LOWER(COALESCE(action, \'\')) like ?', [$likePattern])
                        ->orWhereRaw('LOWER(module) like ?', [$likePattern])
                        ->orWhereRaw('LOWER(COALESCE(ip_address, \'\')) like ?', [$likePattern])
                        ->orWhereRaw('LOWER(COALESCE(location, \'\')) like ?', [$likePattern])
                        ->orWhereRaw('LOWER(COALESCE(request_id, \'\')) like ?', [$likePattern]);
                });
            }
        }

        if ($filters['eventType'] !== null) {
            $query->where('event_type', $filters['eventType']);
        }

        if ($filters['severity'] !== null) {
            $query->where('severity', $filters['severity']);
        }

        if ($filters['status'] !== null) {
            if ($filters['status'] === 'success') {
                $query->whereIn('status', ['1', 'success', 'true']);
            } elseif ($filters['status'] === 'suspicious') {
                $query->whereIn('status', ['3', 'suspicious']);
            } elseif ($filters['status'] === 'failed') {
                $query->where(static function ($subQuery): void {
                    $subQuery->whereNull('status')
                        ->orWhereNotIn('status', ['1', 'success', 'true', '3', 'suspicious']);
                });
            } else {
                $query->where('status', $filters['status']);
            }
        }

        $query->orderBy($filters['sort_by'], $filters['sort_dir']);
        if ($filters['sort_by'] !== 'id') {
            $query->orderByDesc('id');
        }

        $logs = $query->paginate($filters['per_page'])
            ->through(fn (SecurityLog $log): array => $this->formatListItem($log));

        $stats = $this->resolveStats();

        return Inertia::render('admin/security-log/index', [
            'logs' => $logs,
            'filters' => [
                'search' => $filters['search'],
                'eventType' => $filters['eventType'],
                'severity' => $filters['severity'],
                'status' => $filters['status'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'totalLogs' => $stats['total'],
            'successLogs' => $stats['success'],
            'failedLogs' => $stats['failed'],
            'suspiciousLogs' => $stats['suspicious'],
            'eventTypeOptions' => $this->resolveEventTypeOptions(),
            'severityOptions' => $this->resolveSeverityOptions(),
            'statusOptions' => $this->resolveStatusOptions(),
            'perPageOptions' => self::PER_PAGE_OPTIONS,
            'urls' => [
                'list' => route('admin.security-log.index'),
            ],
        ]);
    }

    public function show(int $id): Response|RedirectResponse
    {
        $log = SecurityLog::query()
            ->with(['user:id,username,email'])
            ->whereKey($id)
            ->first();

        if ($log === null) {
            return redirect()
                ->route('admin.security-log.index')
                ->with([
                    'type' => 'error',
                    'message' => trans('admin.messages.notFound'),
                ]);
        }

        return Inertia::render('admin/security-log/show', [
            'item' => $this->formatDetailItem($log),
            'urls' => [
                'list' => route('admin.security-log.index'),
            ],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function formatListItem(SecurityLog $log): array
    {
        return [
            'id' => (int) $log->id,
            'user_id' => $log->user_id !== null ? (int) $log->user_id : null,
            'target_account' => $log->target_account,
            'username_snapshot' => $log->username_snapshot,
            'role_code_snapshot' => $log->role_code_snapshot,
            'module' => $log->module,
            'subsystem' => $log->subsystem,
            'event_type' => $log->event_type,
            'action' => $log->action,
            'table_name' => $log->table_name,
            'record_id' => $log->record_id !== null ? (int) $log->record_id : null,
            'target_summary' => $log->target_summary,
            'description' => $log->description,
            'location' => $log->location,
            'ip_address' => $log->ip_address,
            'client_type' => $log->client_type,
            'request_id' => $log->request_id,
            'method' => $log->method,
            'status_code' => $log->status_code !== null ? (int) $log->status_code : null,
            'duration_ms' => $log->duration_ms !== null ? (int) $log->duration_ms : null,
            'status' => $this->normalizeStatus($log->getRawOriginal('status'), $log->status_code),
            'severity' => $log->severity,
            'created_at' => DateTimeHelper::formatNullableDateTime($log->created_at),
            'urls' => [
                'show' => route('admin.security-log.show', ['id' => $log->id]),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatDetailItem(SecurityLog $log): array
    {
        return array_merge($this->formatListItem($log), [
            'impersonated_by' => $log->impersonated_by !== null ? (int) $log->impersonated_by : null,
            'approved_by' => $log->approved_by !== null ? (int) $log->approved_by : null,
            'user_email' => $log->user?->email,
            'user_show_url' => $log->user_id ? route('admin.user.show', ['id' => $log->user_id]) : null,
            'ip_country' => $log->ip_country,
            'user_agent' => $log->user_agent,
            'session_id' => $log->session_id,
            'device_id' => $log->device_id,
            'trace_id' => $log->trace_id,
            'span_id' => $log->span_id,
            'url' => $log->url,
            'query_params' => $log->query_params,
            'old_data' => $log->old_data,
            'new_data' => $log->new_data,
            'diff_data' => $log->diff_data,
            'changed_fields' => $log->changed_fields,
            'error_message' => $log->error_message,
            'stack_trace' => $log->stack_trace,
            'reason' => $log->reason,
            'metadata' => $log->metadata,
        ]);
    }

    private function normalizeStatus(mixed $rawStatus, ?int $statusCode): string
    {
        $normalized = strtolower(trim((string) ($rawStatus ?? '')));
        if (in_array($normalized, ['3', 'suspicious'], true)) {
            return 'suspicious';
        }
        if (in_array($normalized, ['1', 'success', 'true'], true)) {
            return 'success';
        }
        if ($normalized === '' && $statusCode !== null && $statusCode >= 200 && $statusCode < 400) {
            return 'success';
        }

        return 'failed';
    }

    /**
     * @return array{total: int, success: int, failed: int, suspicious: int}
     */
    private function resolveStats(): array
    {
        $compute = static function (): array {
            $counts = SecurityLog::query()
                ->selectRaw(
                    'COUNT(*) as total, '
                    .'SUM(CASE WHEN status IN (\'1\', \'success\', \'true\') THEN 1 ELSE 0 END) as success_count, '
                    .'SUM(CASE WHEN status IN (\'3\', \'suspicious\') THEN 1 ELSE 0 END) as suspicious_count, '
                    .'SUM(CASE WHEN status IS NULL OR status NOT IN (\'1\', \'success\', \'true\', \'3\', \'suspicious\') THEN 1 ELSE 0 END) as failed_count'
                )
                ->first();

            return [
                'total' => (int) ($counts?->total ?? 0),
                'success' => (int) ($counts?->success_count ?? 0),
                'failed' => (int) ($counts?->failed_count ?? 0),
                'suspicious' => (int) ($counts?->suspicious_count ?? 0),
            ];
        };

        if (app()->runningUnitTests()) {
            return $compute();
        }

        return Cache::remember('admin:security-log:stats', 30, $compute);
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private function resolveEventTypeOptions(): array
    {
        $compute = static fn (): array => SecurityLog::query()
            ->select('event_type')
            ->distinct()
            ->orderBy('event_type')
            ->pluck('event_type')
            ->filter(static fn ($v): bool => is_string($v) && $v !== '')
            ->map(static fn (string $eventType): array => ['value' => $eventType, 'label' => $eventType])
            ->values()
            ->all();

        if (app()->runningUnitTests()) {
            return $compute();
        }

        return Cache::remember('admin:security-log:event-types', 60, $compute);
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private function resolveSeverityOptions(): array
    {
        return [
            ['value' => 'INFO', 'label' => 'INFO'],
            ['value' => 'WARNING', 'label' => 'WARNING'],
            ['value' => 'ERROR', 'label' => 'ERROR'],
            ['value' => 'CRITICAL', 'label' => 'CRITICAL'],
        ];
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private function resolveStatusOptions(): array
    {
        return [
            ['value' => 'success', 'label' => trans('admin.securityLog.statuses.success')],
            ['value' => 'failed', 'label' => trans('admin.securityLog.statuses.failed')],
            ['value' => 'suspicious', 'label' => trans('admin.securityLog.statuses.suspicious')],
        ];
    }

    /**
     * @return array{
     *     search: ?string,
     *     eventType: ?string,
     *     severity: ?string,
     *     status: ?string,
     *     sortBy: string,
     *     sortDir: string,
     *     perPage: int,
     *     sort_by: string,
     *     sort_dir: string,
     *     per_page: int,
     *     page: int
     * }
     */
    private function resolveFilters(Request $request): array
    {
        $rawSearch = $request->query('search');
        $trimmedSearch = is_string($rawSearch) ? trim($rawSearch) : '';
        $search = $trimmedSearch !== '' ? $trimmedSearch : null;

        $rawEventType = $request->query('eventType');
        $eventType = is_string($rawEventType) && trim($rawEventType) !== '' ? trim($rawEventType) : null;

        $rawSeverity = $request->query('severity');
        $severity = is_string($rawSeverity) && trim($rawSeverity) !== '' ? trim($rawSeverity) : null;

        $rawStatus = $request->query('status');
        $status = is_string($rawStatus) && trim($rawStatus) !== '' ? trim($rawStatus) : null;

        $requestedSortBy = $request->query('sortBy', $request->query('sort_by', 'id'));
        $sortByKey = is_string($requestedSortBy) && array_key_exists($requestedSortBy, self::SORT_COLUMN_MAP)
            ? $requestedSortBy
            : 'id';
        $sortColumn = self::SORT_COLUMN_MAP[$sortByKey];

        $requestedSortDir = strtolower((string) $request->query('sortDir', $request->query('sort_dir', 'desc')));
        $sortDir = in_array($requestedSortDir, ['asc', 'desc'], true) ? $requestedSortDir : 'desc';

        $requestedPerPage = (int) $request->query('perPage', $request->query('per_page', self::PER_PAGE_OPTIONS[0]));
        $perPage = in_array($requestedPerPage, self::PER_PAGE_OPTIONS, true) ? $requestedPerPage : self::PER_PAGE_OPTIONS[0];

        return [
            'search' => $search,
            'eventType' => $eventType,
            'severity' => $severity,
            'status' => $status,
            'sortBy' => $sortByKey,
            'sortDir' => $sortDir,
            'perPage' => $perPage,
            'sort_by' => $sortColumn,
            'sort_dir' => $sortDir,
            'per_page' => $perPage,
            'page' => max(1, (int) $request->query('page', 1)),
        ];
    }
}
