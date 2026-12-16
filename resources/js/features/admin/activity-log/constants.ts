import type { SortDirection } from '@/features/admin/activity-log/types';

export const DEFAULT_SORT_BY = 'id';
export const DEFAULT_SORT_DIR: SortDirection = 'desc';
export const PER_PAGE_OPTIONS = [10, 25, 50, 100] as const;

export const SORT_ACCESSOR_TO_QUERY: Record<string, string> = {
    id: 'id',
    created_at: 'createdAt',
    action: 'action',
    module: 'module',
    severity: 'severity',
    status: 'status',
    duration_ms: 'durationMs',
};

export const QUERY_TO_COLUMN_ACCESSOR: Record<string, string> = {
    id: 'id',
    createdAt: 'created_at',
    action: 'action',
    module: 'module',
    severity: 'severity',
    status: 'status',
    durationMs: 'duration_ms',
};
