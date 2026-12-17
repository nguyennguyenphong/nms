<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\ActivityLog;

use App\Helpers\DateTimeHelper;
use App\Models\ActivityLog;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Read-only controller for observing and auditing Activity Logs.
 */
class ActivityLogController extends Controller
{
    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    private const SORT_COLUMN_MAP = [
        'id' => 'id',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
        'action' => 'action',
        'module' => 'module',
        'severity' => 'severity',
        'status' => 'status',
        'durationMs' => 'duration_ms',
        'duration_ms' => 'duration_ms',
    ];

    public function index(Request $request): Response
    {
        $filters = $this->resolveFilters($request);

        $query = ActivityLog::query()
            ->select([
                'id',
                'user_id',
                'username_snapshot',
                'role_code_snapshot',
                'module',
                'subsystem',
                'action',
                'severity',
                'model_type',
                'model_name',
                'table_name',
                'record_id',
                'target_summary',
                'description',
                'ip_address',
                'client_type',
                'request_id',
                'method',
                'status_code',
                'duration_ms',
                'status',
                'is_security_event',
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
                    $subQuery->whereRaw('LOWER(COALESCE(username_snapshot, \'\')) like ?', [$likePattern])
                        ->orWhereRaw('LOWER(action) like ?', [$likePattern])
                        ->orWhereRaw('LOWER(module) like ?', [$likePattern])
                        ->orWhereRaw('LOWER(COALESCE(table_name, \'\')) like ?', [$likePattern])
                        ->orWhereRaw('LOWER(COALESCE(model_name, \'\')) like ?', [$likePattern])
                        ->orWhereRaw('LOWER(COALESCE(target_summary, \'\')) like ?', [$likePattern])
                        ->orWhereRaw('LOWER(COALESCE(ip_address, \'\')) like ?', [$likePattern])
                        ->orWhereRaw('LOWER(COALESCE(request_id, \'\')) like ?', [$likePattern]);
                });
            }
        }

        if ($filters['action'] !== null) {
            $query->where('action', $filters['action']);
        }

        if ($filters['severity'] !== null) {
            $query->where('severity', $filters['severity']);
        }

        if ($filters['status'] !== null) {
            if ($filters['status'] === 'success') {
                $query->whereIn('status', ['1', 'success', 'true']);
            } elseif ($filters['status'] === 'failed') {
                $query->where(static function ($subQuery): void {
                    $subQuery->whereNull('status')
                        ->orWhereNotIn('status', ['1', 'success', 'true']);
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
            ->through(fn (ActivityLog $log): array => $this->formatListItem($log));

        $stats = $this->resolveStats();

        return Inertia::render('admin/activity-log/index', [
            'logs' => $logs,
            'filters' => [
                'search' => $filters['search'],
                'action' => $filters['action'],
                'severity' => $filters['severity'],
                'status' => $filters['status'],
                'sortBy' => $filters['sortBy'],
                'sortDir' => $filters['sortDir'],
                'perPage' => $filters['perPage'],
            ],
            'totalLogs' => $stats['total'],
            'successLogs' => $stats['success'],
            'failedLogs' => $stats['failed'],
            'securityLogs' => $stats['security'],
            'actionOptions' => $this->resolveActionOptions(),
            'severityOptions' => $this->resolveSeverityOptions(),
            'statusOptions' => $this->resolveStatusOptions(),
            'perPageOptions' => self::PER_PAGE_OPTIONS,
            'urls' => [
                'index' => route('admin.activity-log.index'),
            ],
        ]);
    }

    public function show(int $id): Response|RedirectResponse
    {
        $log = ActivityLog::query()
            ->with(['user:id,username,email'])
            ->whereKey($id)
            ->first();

        if ($log === null) {
            return redirect()
                ->route('admin.activity-log.index')
                ->with([
                    'type' => 'error',
                    'message' => trans('admin.messages.notFound'),
                ]);
        }

        return Inertia::render('admin/activity-log/show', [
            'item' => $this->formatDetailItem($log),
            'urls' => [
                'index' => route('admin.activity-log.index'),
            ],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function formatListItem(ActivityLog $log): array
    {
        return [
            'id' => (int) $log->id,
            'user_id' => $log->user_id !== null ? (int) $log->user_id : null,
            'username_snapshot' => $log->username_snapshot,
            'role_code_snapshot' => $log->role_code_snapshot,
            'module' => $log->module,
            'subsystem' => $log->subsystem,
            'action' => $log->action,
            'severity' => $log->severity,
            'model_type' => $log->model_type,
            'model_name' => $log->model_name,
            'table_name' => $log->table_name,
            'record_id' => (int) $log->record_id,
            'target_summary' => $log->target_summary,
            'description' => $log->description,
            'ip_address' => $log->ip_address,
            'client_type' => $log->client_type,
            'request_id' => $log->request_id,
            'method' => $log->method,
            'status_code' => $log->status_code !== null ? (int) $log->status_code : null,
            'duration_ms' => $log->duration_ms !== null ? (int) $log->duration_ms : null,
            'status' => $this->isSuccessStatus($log->status, $log->status_code) ? 'success' : 'failed',
            'is_security_event' => (bool) $log->is_security_event,
            'created_at' => DateTimeHelper::formatNullableDateTime($log->created_at),
            'urls' => [
                'show' => route('admin.activity-log.show', ['id' => $log->id]),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatDetailItem(ActivityLog $log): array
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
            'old_values' => $log->old_values,
            'new_values' => $log->new_values,
            'diff_data' => $log->diff_data,
            'changed_fields' => $log->changed_fields,
            'error_message' => $log->error_message,
            'stack_trace' => $log->stack_trace,
            'reason' => $log->reason,
            'metadata' => $log->metadata,
        ]);
    }

    private function isSuccessStatus(mixed $status, ?int $statusCode): bool
    {
        if ($status !== null && $status !== '') {
            return in_array(strtolower((string) $status), ['1', 'success', 'true'], true);
        }

        return $statusCode !== null && $statusCode >= 200 && $statusCode < 400;
    }

    /**
     * @return array{total: int, success: int, failed: int, security: int}
     */
    private function resolveStats(): array
    {
        $compute = static function (): array {
            $counts = ActivityLog::query()
                ->selectRaw(
                    'COUNT(*) as total, '
                    .'SUM(CASE WHEN status IN (\'1\', \'success\', \'true\') THEN 1 ELSE 0 END) as success_count, '
                    .'SUM(CASE WHEN status IS NULL OR status NOT IN (\'1\', \'success\', \'true\') THEN 1 ELSE 0 END) as failed_count, '
                    .'SUM(CASE WHEN is_security_event = true THEN 1 ELSE 0 END) as security_count'
                )
                ->first();

            return [
                'total' => (int) ($counts?->total ?? 0),
                'success' => (int) ($counts?->success_count ?? 0),
                'failed' => (int) ($counts?->failed_count ?? 0),
                'security' => (int) ($counts?->security_count ?? 0),
            ];
        };

        if (app()->runningUnitTests()) {
            return $compute();
        }

        return Cache::remember('admin:activity-log:stats', 30, $compute);
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private function resolveActionOptions(): array
    {
        $compute = static fn (): array => ActivityLog::query()
            ->select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action')
            ->filter(static fn ($v): bool => is_string($v) && $v !== '')
            ->map(static fn (string $action): array => ['value' => $action, 'label' => $action])
            ->values()
            ->all();

        if (app()->runningUnitTests()) {
            return $compute();
        }

        return Cache::remember('admin:activity-log:actions', 60, $compute);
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
            ['value' => 'success', 'label' => trans('admin.activityLog.statuses.success')],
            ['value' => 'failed', 'label' => trans('admin.activityLog.statuses.failed')],
        ];
    }

    /**
     * @return array{
     *     search: ?string,
     *     action: ?string,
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

        $rawAction = $request->query('action');
        $action = is_string($rawAction) && trim($rawAction) !== '' ? trim($rawAction) : null;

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
            'action' => $action,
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
