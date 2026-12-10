import { router } from '@inertiajs/react';
import { useCallback, useState } from 'react';

import {
    buildRetreatActionUrls,
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/retreat/constants';
import type {
    Retreat,
    RetreatColumnAccessor,
    RetreatFilters,
    RetreatSortBy,
    RetreatSortDirection,
} from '@/features/admin/retreat/types';

interface UseRetreatProps {
    filters: RetreatFilters;
    indexUrl: string;
    currentPage: number;
}

export default function useRetreat({
    filters,
    indexUrl,
    currentPage,
}: UseRetreatProps) {
    const [prevFilters, setPrevFilters] = useState({
        search: filters.search,
        perPage: filters.perPage,
    });
    const [search, setSearch] = useState(filters.search ?? '');
    const [perPage, setPerPage] = useState(String(filters.perPage));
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
        setPerPage(String(filters.perPage));
    }

    const visitIndex = useCallback(
        (
            overrides: Partial<{
                search: string;
                sortBy: RetreatSortBy;
                sortDir: RetreatSortDirection;
                perPage: number;
                page: number;
            }> = {},
            replace = false,
        ) => {
            router.get(
                indexUrl,
                {
                    search: overrides.search ?? search,
                    sortBy: overrides.sortBy ?? filters.sortBy,
                    sortDir: overrides.sortDir ?? filters.sortDir,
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

    const searchRetreats = useCallback(() => {
        visitIndex({ search, page: 1 }, true);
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
        (accessor: string, direction: RetreatSortDirection) => {
            const sortBy = SORT_ACCESSOR_TO_QUERY[accessor as RetreatColumnAccessor];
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

    const changePage = useCallback(
        (page: number) => {
            visitIndex({ page });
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

    const navigateToDetail = useCallback(
        (retreat: Retreat) => {
            const { detailUrl } = buildRetreatActionUrls(indexUrl, retreat.id);
            router.visit(detailUrl);
        },
        [indexUrl],
    );

    const navigateToDelete = useCallback(
        (retreat: Retreat) => {
            const { deleteConfirmationUrl } = buildRetreatActionUrls(indexUrl, retreat.id);
            router.visit(deleteConfirmationUrl);
        },
        [indexUrl],
    );

    const hasActiveFilters = Boolean(
        filters.search ||
            filters.sortBy !== DEFAULT_SORT_BY ||
            filters.sortDir !== DEFAULT_SORT_DIR ||
            filters.perPage !== DEFAULT_PER_PAGE,
    );

    return {
        search,
        setSearch,
        perPage,
        fetching,
        hasActiveFilters,
        searchRetreats,
        resetFilters,
        changeSort,
        changePage,
        changeRecordsPerPage,
        navigateToDetail,
        navigateToDelete,
    };
}
