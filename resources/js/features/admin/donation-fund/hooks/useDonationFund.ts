import { router } from '@inertiajs/react';
import { useState } from 'react';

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

const sortableColumns = new Set<string>([
    'fund_name',
    'slug',
    'goal_amount',
    'raised_amount',
    'start_date',
    'end_date',
    'is_active',
    'display_order',
    'created_at',
    'updated_at',
]);

function isSortableColumn(value: string): value is DonationFundSortBy {
    return sortableColumns.has(value);
}

export default function useDonationFund({
    filters,
    indexUrl,
    currentPage,
}: UseDonationFundProps) {
    const [prevFilters, setPrevFilters] = useState({
        search: filters.search,
        perPage: filters.per_page,
    });
    const [search, setSearch] = useState(filters.search ?? '');
    const [perPage, setPerPage] = useState(String(filters.per_page));
    const [fetching, setFetching] = useState(false);

    if (
        prevFilters.search !== filters.search ||
        prevFilters.perPage !== filters.per_page
    ) {
        setPrevFilters({
            search: filters.search,
            perPage: filters.per_page,
        });
        setSearch(filters.search ?? '');
        setPerPage(String(filters.per_page));
    }

    const hasActiveFilters = search.trim() !== '' || filters.per_page !== 10;

    function visitIndex(
        overrides: Partial<{
            search: string;
            sort_by: DonationFundSortBy;
            sort_dir: DonationFundSortDirection;
            per_page: number;
            page: number;
        }> = {},
        replace = false,
    ) {
        router.get(
            indexUrl,
            {
                search,
                sort_by: filters.sort_by,
                sort_dir: filters.sort_dir,
                per_page: Number(perPage),
                page: currentPage,
                ...overrides,
            },
            {
                preserveState: true,
                preserveScroll: true,
                replace,
                onStart: () => setFetching(true),
                onFinish: () => setFetching(false),
            },
        );
    }

    function searchFunds() {
        visitIndex({ search: search.trim(), page: 1 }, true);
    }

    function resetFilters() {
        setSearch('');
        setPerPage('10');
        visitIndex(
            {
                search: '',
                sort_by: 'display_order',
                sort_dir: 'asc',
                per_page: 10,
                page: 1,
            },
            true,
        );
    }

    function changeSort(sortBy: string, sortDir: DonationFundSortDirection) {
        if (!isSortableColumn(sortBy)) {
            return;
        }

        visitIndex({
            sort_by: sortBy,
            sort_dir: sortDir,
            page: 1,
        });
    }

    function changeRecordsPerPage(nextPerPage: number) {
        setPerPage(String(nextPerPage));
        visitIndex({
            per_page: nextPerPage,
            page: 1,
        });
    }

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
