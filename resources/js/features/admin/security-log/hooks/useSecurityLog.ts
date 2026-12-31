import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
} from '@/features/admin/security-log/constants';
import type { SecurityLogFilters } from '@/features/admin/security-log/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface SecurityLogExtraFilters {
    eventType: string | null;
    severity: string | null;
    status: string | null;
}

interface UseSecurityLogOptions {
    indexUrl: string;
    filters: SecurityLogFilters;
}

const EXTRA_FILTER_DEFAULTS: SecurityLogExtraFilters = {
    eventType: null,
    severity: null,
    status: null,
};

export function useSecurityLog({ indexUrl, filters }: UseSecurityLogOptions) {
    const resourceFilters = useResourceFilters<SecurityLogExtraFilters>({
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
        handleEventTypeFilterChange: (eventType: string | null) =>
            setExtraFilter('eventType', eventType),
        handleSeverityFilterChange: (severity: string | null) =>
            setExtraFilter('severity', severity),
        handleStatusFilterChange: (status: string | null) =>
            setExtraFilter('status', status),
    };
}
