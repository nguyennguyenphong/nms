import { router } from '@inertiajs/react';
import { useCallback, useState } from 'react';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
} from '@/features/admin/permission/constants';
import type {
    PermissionFilters,
    SortDirection,
} from '@/features/admin/permission/types';

interface UsePermissionOptions {
    indexUrl: string;
    filters: PermissionFilters;
}

export function usePermission({ indexUrl, filters }: UsePermissionOptions) {
    const [search, setSearch] = useState(filters.search ?? '');
    const [fetching, setFetching] = useState(false);

    const navigate = useCallback(
        (nextFilters: PermissionFilters) => {
            const params: Record<string, string | number> = {};
            const searchValue = (nextFilters.search ?? '').trim();
            if (searchValue !== '') {
                params.search = searchValue;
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

    const hasActiveFilters = Boolean((filters.search ?? '').trim() !== '');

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
