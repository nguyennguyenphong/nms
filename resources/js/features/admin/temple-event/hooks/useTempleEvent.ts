import { router } from '@inertiajs/react';
import { useState } from 'react';

import type {
    TempleEventFilters,
    TempleEventSortBy,
    TempleEventSortDirection,
} from '@/features/admin/temple-event/types';

interface UseTempleEventProps {
    filters: TempleEventFilters;
    indexUrl: string;
    currentPage: number;
}

const sortableColumns = new Set<string>([
    'title',
    'slug',
    'status',
    'start_date',
    'end_date',
    'created_at',
    'updated_at',
]);

function isSortableColumn(value: string): value is TempleEventSortBy {
    return sortableColumns.has(value);
}

export default function useTempleEvent({
    filters,
    indexUrl,
    currentPage,
}: UseTempleEventProps) {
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

    function visitIndex(
        overrides: Partial<{
            search: string;
            sort_by: TempleEventSortBy;
            sort_dir: TempleEventSortDirection;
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

    function searchEvents() {
        visitIndex({ search, page: 1 }, true);
    }

    function resetFilters() {
        setSearch('');
        setPerPage('10');
        visitIndex(
            {
                search: '',
                sort_by: 'updated_at',
                sort_dir: 'desc',
                per_page: 10,
                page: 1,
            },
            true,
        );
    }

    function changeSort(sortBy: string, direction: TempleEventSortDirection) {
        if (!isSortableColumn(sortBy)) {
            return;
        }
        visitIndex({
            sort_by: sortBy,
            sort_dir: direction,
            page: 1,
        });
    }

    function changeRecordsPerPage(value: number) {
        setPerPage(String(value));
        visitIndex({ per_page: value, page: 1 });
    }

    const hasActiveFilters =
        Boolean(search.trim() || filters.search?.trim()) ||
        filters.sort_by !== 'updated_at' ||
        filters.sort_dir !== 'desc' ||
        Number(perPage) !== 10;

    return {
        search,
        setSearch,
        perPage,
        fetching,
        hasActiveFilters,
        searchEvents,
        resetFilters,
        changeSort,
        changeRecordsPerPage,
        visitIndex,
    };
}
