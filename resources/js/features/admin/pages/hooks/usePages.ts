import { router } from '@inertiajs/react';
import { useState } from 'react';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
} from '@/features/admin/pages/constants';
import type {
    PageFilters,
    SortDirection,
} from '@/features/admin/pages/types';

interface UsePageOptions {
    indexUrl: string;
    filters: PageFilters;
}

export function usePages({ indexUrl, filters }: UsePageOptions) {
    const [search, setSearch] = useState(filters.search ?? '');
    const [fetching, setFetching] = useState(false);

    const hasActiveFilters = Boolean(
        filters.search ||
            filters.status ||
            filters.systemType ||
            (filters.sortBy && filters.sortBy !== DEFAULT_SORT_BY) ||
            (filters.sortDir && filters.sortDir !== DEFAULT_SORT_DIR) ||
            (filters.perPage && filters.perPage !== 10),
    );

    const visit = (next: Partial<PageFilters>) => {
        const merged: PageFilters = {
            search: next.search !== undefined ? next.search : filters.search,
            status: next.status !== undefined ? next.status : filters.status,
            systemType:
                next.systemType !== undefined
                    ? next.systemType
                    : filters.systemType,
            sortBy: next.sortBy ?? filters.sortBy ?? DEFAULT_SORT_BY,
            sortDir: next.sortDir ?? filters.sortDir ?? DEFAULT_SORT_DIR,
            perPage: next.perPage ?? filters.perPage ?? 10,
            page: next.page ?? 1,
        };

        const query: Record<string, string | number> = {};
        if (merged.search) query.search = merged.search;
        if (merged.status) query.status = merged.status;
        if (merged.systemType) query.systemType = merged.systemType;
        if (merged.sortBy) query.sortBy = merged.sortBy;
        if (merged.sortDir) query.sortDir = merged.sortDir;
        if (merged.perPage) query.perPage = merged.perPage;
        if (merged.page && merged.page > 1) query.page = merged.page;

        setFetching(true);
        router.get(indexUrl, query, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            onFinish: () => setFetching(false),
        });
    };

    const handleSearchSubmit = () => {
        visit({ search: search.trim() || null, page: 1 });
    };

    const handleResetFilters = () => {
        setSearch('');
        visit({
            search: null,
            status: null,
            systemType: null,
            sortBy: DEFAULT_SORT_BY,
            sortDir: DEFAULT_SORT_DIR,
            perPage: 10,
            page: 1,
        });
    };

    const handleSortChange = (sortBy: string, sortDir: SortDirection) => {
        visit({ sortBy, sortDir, page: 1 });
    };

    const handleRecordsPerPageChange = (perPage: number) => {
        visit({ perPage, page: 1 });
    };

    const handlePageChange = (page: number) => {
        visit({ page });
    };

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
