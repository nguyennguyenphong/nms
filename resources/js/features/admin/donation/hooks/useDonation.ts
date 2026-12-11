import { router } from '@inertiajs/react';
import { useCallback, useState } from 'react';

import {
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    isColumnAccessor,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/donation/constants';
import type {
    DonationFilters,
    DonationSortBy,
    DonationSortDirection,
} from '@/features/admin/donation/types';

interface UseDonationProps {
    filters: DonationFilters;
    indexUrl: string;
    currentPage: number;
}

export default function useDonation({
    filters,
    indexUrl,
    currentPage,
}: UseDonationProps) {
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
                fundId: number | null;
                status: string | null;
                paymentMethod: string | null;
                sortBy: DonationSortBy;
                sortDir: DonationSortDirection;
                perPage: number;
                page: number;
            }> = {},
            replace = false,
        ) => {
            const nextFundId =
                overrides.fundId !== undefined ? overrides.fundId : filters.fundId;
            const nextStatus =
                overrides.status !== undefined ? overrides.status : filters.status;
            const nextPaymentMethod =
                overrides.paymentMethod !== undefined
                    ? overrides.paymentMethod
                    : filters.paymentMethod;

            router.get(
                indexUrl,
                {
                    search: overrides.search ?? search,
                    ...(nextFundId ? { fundId: nextFundId } : {}),
                    ...(nextStatus ? { status: nextStatus } : {}),
                    ...(nextPaymentMethod
                        ? { paymentMethod: nextPaymentMethod }
                        : {}),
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
        [
            indexUrl,
            search,
            filters.fundId,
            filters.status,
            filters.paymentMethod,
            filters.sortBy,
            filters.sortDir,
            perPage,
            currentPage,
        ],
    );

    const searchDonations = useCallback(() => {
        visitIndex({ search: search.trim(), page: 1 }, true);
    }, [visitIndex, search]);

    const resetFilters = useCallback(() => {
        setSearch('');
        setPerPage(String(DEFAULT_PER_PAGE));
        visitIndex(
            {
                search: '',
                fundId: null,
                status: null,
                paymentMethod: null,
                sortBy: DEFAULT_SORT_BY,
                sortDir: DEFAULT_SORT_DIR,
                perPage: DEFAULT_PER_PAGE,
                page: 1,
            },
            true,
        );
    }, [visitIndex]);

    const changeSort = useCallback(
        (accessor: string, sortDir: DonationSortDirection) => {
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

    const changeFundFilter = useCallback(
        (value: string | null) => {
            visitIndex({
                fundId: value ? Number(value) : null,
                page: 1,
            });
        },
        [visitIndex],
    );

    const changeStatusFilter = useCallback(
        (value: string | null) => {
            visitIndex({
                status: value || null,
                page: 1,
            });
        },
        [visitIndex],
    );

    const changePaymentMethodFilter = useCallback(
        (value: string | null) => {
            visitIndex({
                paymentMethod: value || null,
                page: 1,
            });
        },
        [visitIndex],
    );

    const hasActiveFilters =
        Boolean(search.trim() || filters.search?.trim()) ||
        Boolean(filters.fundId) ||
        Boolean(filters.status) ||
        Boolean(filters.paymentMethod) ||
        filters.sortBy !== DEFAULT_SORT_BY ||
        filters.sortDir !== DEFAULT_SORT_DIR ||
        filters.perPage !== DEFAULT_PER_PAGE;

    return {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        searchDonations,
        resetFilters,
        changeSort,
        changeRecordsPerPage,
        changeFundFilter,
        changeStatusFilter,
        changePaymentMethodFilter,
        visitIndex,
    };
}
