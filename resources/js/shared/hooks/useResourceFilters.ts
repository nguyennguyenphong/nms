import { router } from '@inertiajs/react';
import { useState } from 'react';

export interface BaseResourceFilters {
    search?: string | null;
    sortBy?: string;
    sortDir?: 'asc' | 'desc';
    perPage?: number;
    page?: number;
}

interface UseResourceFiltersOptions {
    indexUrl: string;
    filters: BaseResourceFilters;
    defaultSortBy?: string;
    defaultSortDir?: 'asc' | 'desc';
}

export function useResourceFilters({
    indexUrl,
    filters,
    defaultSortBy = 'updatedAt',
    defaultSortDir = 'desc',
}: UseResourceFiltersOptions) {
    const [search, setSearch] = useState(filters.search ?? '');
    const [fetching, setFetching] = useState(false);

    const hasActiveFilters = Boolean(
        filters.search ||
            (filters.sortBy && filters.sortBy !== defaultSortBy) ||
            (filters.sortDir && filters.sortDir !== defaultSortDir) ||
            (filters.perPage && filters.perPage !== 10),
    );

    const visit = (next: Partial<BaseResourceFilters>) => {
        const merged: BaseResourceFilters = {
            search: next.search !== undefined ? next.search : filters.search,
            sortBy: next.sortBy ?? filters.sortBy ?? defaultSortBy,
            sortDir: next.sortDir ?? filters.sortDir ?? defaultSortDir,
            perPage: next.perPage ?? filters.perPage ?? 10,
            page: next.page ?? 1,
        };

        const query: Record<string, string | number> = {};
        if (merged.search) query.search = merged.search;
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

    return {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        handleSearchSubmit: () => visit({ search: search.trim() || null, page: 1 }),
        handleResetFilters: () => {
            setSearch('');
            visit({
                search: null,
                sortBy: defaultSortBy,
                sortDir: defaultSortDir,
                perPage: 10,
                page: 1,
            });
        },
        handleSortChange: (sortBy: string, sortDir: 'asc' | 'desc') =>
            visit({ sortBy, sortDir, page: 1 }),
        handleRecordsPerPageChange: (perPage: number) =>
            visit({ perPage, page: 1 }),
        handlePageChange: (page: number) => visit({ page }),
    };
}
