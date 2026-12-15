import { router } from '@inertiajs/react';
import { useCallback, useState } from 'react';

import {
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/buddhist/constants';
import type {
    BuddhistFilters,
    BuddhistSortBy,
    BuddhistSortDirection,
} from '@/features/admin/buddhist/types';

interface UseBuddhistProps {
    filters: BuddhistFilters;
    indexUrl: string;
    currentPage: number;
}

export default function useBuddhist({
    filters,
    indexUrl,
    currentPage,
}: UseBuddhistProps) {
    const [prevFilters, setPrevFilters] = useState({
        search: filters.search,
        perPage: filters.perPage,
    });
    const [search, setSearch] = useState(filters.search ?? '');
    const [perPage, setPerPage] = useState(String(filters.perPage ?? DEFAULT_PER_PAGE));
    const [fetching, setFetching] = useState(false);

    if (
        prevFilters.search !== filters.search ||
        prevFilters.perPage !== filters.perPage
    ) {
        setPrevFilters({
            search: filters.search,
            perPage: filters.perPage,
        });
        setSearch(filters.search ?? '');
        setPerPage(String(filters.perPage ?? DEFAULT_PER_PAGE));
    }

    const visitIndex = useCallback(
        (
            overrides: Partial<{
                search: string;
                sortBy: BuddhistSortBy;
                sortDir: BuddhistSortDirection;
                perPage: number;
                page: number;
            }> = {},
            replace = false,
        ) => {
            const nextSortBy =
                (overrides.sortBy ??
                    (filters.sortBy ? SORT_ACCESSOR_TO_QUERY[filters.sortBy] : undefined)) ||
                DEFAULT_SORT_BY;

            router.get(
                indexUrl,
                {
                    search: overrides.search ?? search,
                    sortBy: nextSortBy,
                    sortDir: overrides.sortDir ?? filters.sortDir ?? DEFAULT_SORT_DIR,
                    perPage: overrides.perPage ?? Number(perPage),
                    page: overrides.page ?? currentPage,
                },
                {
                    preserveState: true,
                    preserveScroll: true,
                    replace,
                    onStart: () => setFetching(true),
                    onFinish: () => setFetching(false),
                },
            );
        },
        [indexUrl, search, filters.sortBy, filters.sortDir, perPage, currentPage],
    );

    const searchBuddhists = useCallback(() => {
        visitIndex({ search: search.trim(), page: 1 }, true);
    }, [visitIndex, search]);

    const resetFilters = useCallback(() => {
        setSearch('');
        setPerPage(String(DEFAULT_PER_PAGE));
        visitIndex(
            {
                search: '',
                sortBy: DEFAULT_SORT_BY,
                sortDir: DEFAULT_SORT_DIR,
                perPage: DEFAULT_PER_PAGE,
                page: 1,
            },
            true,
        );
    }, [visitIndex]);

    const changeSort = useCallback(
        (accessor: string, direction: BuddhistSortDirection) => {
            const sortBy = SORT_ACCESSOR_TO_QUERY[accessor];
            if (!sortBy) {
                return;
            }

            visitIndex({
                sortBy,
                sortDir: direction,
                page: 1,
            });
        },
        [visitIndex],
    );

    const changeRecordsPerPage = useCallback(
        (value: number) => {
            setPerPage(String(value));
            visitIndex({ perPage: value, page: 1 });
        },
        [visitIndex],
    );

    const hasActiveFilters =
        Boolean(search.trim() || filters.search?.trim()) ||
        (filters.sortBy ?? DEFAULT_SORT_BY) !== DEFAULT_SORT_BY ||
        (filters.sortDir ?? DEFAULT_SORT_DIR) !== DEFAULT_SORT_DIR ||
        Number(perPage) !== DEFAULT_PER_PAGE;

    return {
        search,
        setSearch,
        perPage,
        fetching,
        hasActiveFilters,
        searchBuddhists,
        resetFilters,
        changeSort,
        changeRecordsPerPage,
        visitIndex,
    };
}
