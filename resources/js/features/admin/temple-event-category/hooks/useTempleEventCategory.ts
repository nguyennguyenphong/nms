import { router } from '@inertiajs/react';
import { useState } from 'react';

import type {
    EventCategoryFilters,
    EventCategorySortBy,
    EventCategorySortDirection,
} from '@/features/admin/temple-event-category/types';

interface UseTempleEventCategoryProps {
    filters: EventCategoryFilters;
    indexUrl: string;
    currentPage: number;
}

const sortableColumns = new Set<string>([
    'event_category_name',
    'slug',
    'display_order',
    'is_active',
    'updated_at',
    'created_at',
]);

function isSortableColumn(value: string): value is EventCategorySortBy {
    return sortableColumns.has(value);
}

export default function useTempleEventCategory({
    filters,
    indexUrl,
    currentPage,
}: UseTempleEventCategoryProps) {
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
            sort_by: EventCategorySortBy;
            sort_dir: EventCategorySortDirection;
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

    function searchCategories() {
        visitIndex({ search, page: 1 }, true);
    }

    function resetFilters() {
        setSearch('');
        setPerPage('10');
        visitIndex({
            search: '',
            sort_by: 'updated_at',
            sort_dir: 'desc',
            per_page: 10,
            page: 1,
        }, true);
    }

    function changeSort(sortBy: string, direction: EventCategorySortDirection) {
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
        searchCategories,
        resetFilters,
        changeSort,
        changePage: (page: number) => visitIndex({ page }),
        changeRecordsPerPage,
    };
}
