import { router } from '@inertiajs/react';
import { useCallback, useState } from 'react';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
} from '@/features/admin/activity-log/constants';
import type {
    ActivityLogFilters,
    SortDirection,
} from '@/features/admin/activity-log/types';

interface UseActivityLogOptions {
    indexUrl: string;
    filters: ActivityLogFilters;
}

export function useActivityLog({ indexUrl, filters }: UseActivityLogOptions) {
    const [search, setSearch] = useState(filters.search ?? '');
    const [fetching, setFetching] = useState(false);

    const navigate = useCallback(
        (nextFilters: ActivityLogFilters) => {
            const params: Record<string, string | number> = {};
            const searchValue = (nextFilters.search ?? '').trim();
            if (searchValue !== '') {
                params.search = searchValue;
            }
            if (nextFilters.action) {
                params.action = nextFilters.action;
            }
            if (nextFilters.severity) {
                params.severity = nextFilters.severity;
            }
            if (nextFilters.status) {
                params.status = nextFilters.status;
            }
            if (nextFilters.sortBy) {
                params.sortBy = nextFilters.sortBy;
            }
            if (nextFilters.sortDir) {
                params.sortDir = nextFilters.sortDir;
            }
            if (nextFilters.perPage) {
                params.perPage = nextFilters.perPage;
            }
            if (nextFilters.page && nextFilters.page > 1) {
                params.page = nextFilters.page;
            }

            router.get(indexUrl, params, {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onStart: () => setFetching(true),
                onFinish: () => setFetching(false),
            });
        },
        [indexUrl],
    );

    const hasActiveFilters = Boolean(
        (filters.search ?? '').trim() !== '' ||
            filters.action ||
            filters.severity ||
            filters.status,
    );

    return {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        handleSearchSubmit: () =>
            navigate({
                ...filters,
                search,
                page: 1,
            }),
        handleActionFilterChange: (action: string | null) =>
            navigate({
                ...filters,
                search,
                action,
                page: 1,
            }),
        handleSeverityFilterChange: (severity: string | null) =>
            navigate({
                ...filters,
                search,
                severity,
                page: 1,
            }),
        handleStatusFilterChange: (status: string | null) =>
            navigate({
                ...filters,
                search,
                status,
                page: 1,
            }),
        handleResetFilters: () => {
            setSearch('');
            navigate({
                sortBy: DEFAULT_SORT_BY,
                sortDir: DEFAULT_SORT_DIR,
                perPage: filters.perPage ?? 10,
                page: 1,
            });
        },
        handleSortChange: (sortBy: string, sortDir: SortDirection) =>
            navigate({
                ...filters,
                sortBy,
                sortDir,
                page: 1,
            }),
        handleRecordsPerPageChange: (perPage: number) =>
            navigate({
                ...filters,
                perPage,
                page: 1,
            }),
        handlePageChange: (page: number) =>
            navigate({
                ...filters,
                page,
            }),
    };
}
