import { router } from '@inertiajs/react';
import { useCallback, useState } from 'react';

import {
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/user/constants';
import type {
    UserFilters,
    UserSortDirection,
} from '@/features/admin/user/types';

interface UseUserOptions {
    indexUrl: string;
    filters: UserFilters;
}

export function useUser({ indexUrl, filters }: UseUserOptions) {
    const [search, setSearch] = useState(filters.search ?? '');
    const [fetching, setFetching] = useState(false);

    const visitWithFilters = useCallback(
        (nextFilters: UserFilters) => {
            const query: Record<string, string | number> = {};

            if (nextFilters.search && nextFilters.search.trim() !== '') {
                query.search = nextFilters.search.trim();
            }
            if (nextFilters.sortBy && nextFilters.sortBy !== DEFAULT_SORT_BY) {
                query.sortBy = nextFilters.sortBy;
            }
            if (nextFilters.sortDir && nextFilters.sortDir !== DEFAULT_SORT_DIR) {
                query.sortDir = nextFilters.sortDir;
            }
            if (nextFilters.perPage && nextFilters.perPage !== DEFAULT_PER_PAGE) {
                query.perPage = nextFilters.perPage;
            }
            if (nextFilters.page && nextFilters.page > 1) {
                query.page = nextFilters.page;
            }

            router.get(indexUrl, query, {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onStart: () => setFetching(true),
                onFinish: () => setFetching(false),
            });
        },
        [indexUrl],
    );

    const handleSearchSubmit = useCallback(() => {
        visitWithFilters({
            ...filters,
            search,
            page: 1,
        });
    }, [filters, search, visitWithFilters]);

    const handleResetFilters = useCallback(() => {
        setSearch('');
        visitWithFilters({
            sortBy: DEFAULT_SORT_BY,
            sortDir: DEFAULT_SORT_DIR,
            perPage: DEFAULT_PER_PAGE,
            page: 1,
        });
    }, [visitWithFilters]);

    const handleSortChange = useCallback(
        (accessor: string, direction: UserSortDirection) => {
            const sortBy = SORT_ACCESSOR_TO_QUERY[accessor] ?? DEFAULT_SORT_BY;
            visitWithFilters({
                ...filters,
                sortBy,
                sortDir: direction,
                page: 1,
            });
        },
        [filters, visitWithFilters],
    );

    const handleRecordsPerPageChange = useCallback(
        (perPage: number) => {
            visitWithFilters({
                ...filters,
                perPage,
                page: 1,
            });
        },
        [filters, visitWithFilters],
    );

    const handlePageChange = useCallback(
        (page: number) => {
            visitWithFilters({
                ...filters,
                page,
            });
        },
        [filters, visitWithFilters],
    );

    const hasActiveFilters = Boolean(filters.search && filters.search.trim() !== '');

    return {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        handleSearchSubmit,
        handleResetFilters,
        handleSortChange,
        handleRecordsPerPageChange,
        handlePageChange,
    };
}
