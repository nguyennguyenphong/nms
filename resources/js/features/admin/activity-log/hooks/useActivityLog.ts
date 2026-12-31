import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
} from '@/features/admin/activity-log/constants';
import type { ActivityLogFilters } from '@/features/admin/activity-log/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface ActivityLogExtraFilters {
    action: string | null;
    severity: string | null;
    status: string | null;
}

interface UseActivityLogOptions {
    indexUrl: string;
    filters: ActivityLogFilters;
}

const EXTRA_FILTER_DEFAULTS: ActivityLogExtraFilters = {
    action: null,
    severity: null,
    status: null,
};

export function useActivityLog({ indexUrl, filters }: UseActivityLogOptions) {
    const resourceFilters = useResourceFilters<ActivityLogExtraFilters>({
        indexUrl,
        filters,
        defaultSortBy: DEFAULT_SORT_BY,
        defaultSortDir: DEFAULT_SORT_DIR,
        extraFilterDefaults: EXTRA_FILTER_DEFAULTS,
        debounceMs: 300,
    });

    const { setExtraFilter } = resourceFilters;

    return {
        ...resourceFilters,
        handleActionFilterChange: (action: string | null) =>
            setExtraFilter('action', action),
        handleSeverityFilterChange: (severity: string | null) =>
            setExtraFilter('severity', severity),
        handleStatusFilterChange: (status: string | null) =>
            setExtraFilter('status', status),
    };
}
