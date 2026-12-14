import { router } from '@inertiajs/react';
import { useCallback, useState } from 'react';

import {
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    isColumnAccessor,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/donation-fund/constants';
import type {
    DonationFundFilters,
    DonationFundSortBy,
    DonationFundSortDirection,
} from '@/features/admin/donation-fund/types';

interface UseDonationFundProps {
    filters: DonationFundFilters;
    indexUrl: string;
    currentPage: number;
}

export default function useDonationFund({
    filters,
    indexUrl,
    currentPage,
}: UseDonationFundProps) {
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
                sortBy: DonationFundSortBy;
                sortDir: DonationFundSortDirection;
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

    const searchFunds = useCallback(() => {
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
        (accessor: string, sortDir: DonationFundSortDirection) => {
            if (!isColumnAccessor(accessor)) {
                return;
            }

            visitIndex({
                sortBy: SORT_ACCESSOR_TO_QUERY[accessor],
                sortDir,
                page: 1,
            });
        },
        [visitIndex],
    );

    const changeRecordsPerPage = useCallback(
        (nextPerPage: number) => {
            setPerPage(String(nextPerPage));
            visitIndex({
                perPage: nextPerPage,
                page: 1,
            });
        },
        [visitIndex],
    );

    const hasActiveFilters =
        Boolean(filters.search?.trim()) ||
        filters.sortBy !== DEFAULT_SORT_BY ||
        filters.sortDir !== DEFAULT_SORT_DIR ||
        filters.perPage !== DEFAULT_PER_PAGE;

    return {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        searchFunds,
        resetFilters,
        changeSort,
        changeRecordsPerPage,
        visitIndex,
    };
}
