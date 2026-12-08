import { router } from '@inertiajs/react';
import { useState } from 'react';

import type {
    TempleScriptureFilters,
    TempleScriptureSortBy,
    TempleScriptureSortDirection,
} from '@/features/admin/temple-scripture/types';

interface UseTempleScriptureProps {
    filters: TempleScriptureFilters;
    indexUrl: string;
    currentPage: number;
}

const sortableColumns = new Set<string>([
    'title',
    'slug',
    'author',
    'download_count',
    'view_count',
    'is_featured',
    'is_public',
    'created_at',
    'updated_at',
]);

function isSortableColumn(value: string): value is TempleScriptureSortBy {
    return sortableColumns.has(value);
}

export default function useTempleScripture({
    filters,
    indexUrl,
    currentPage,
}: UseTempleScriptureProps) {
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
            sort_by: TempleScriptureSortBy;
            sort_dir: TempleScriptureSortDirection;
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

    function searchScriptures() {
        visitIndex({ search: search.trim(), page: 1 }, true);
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

    function changeSort(sortBy: string, sortDir: TempleScriptureSortDirection) {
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
        searchScriptures,
        resetFilters,
        changeSort,
        changeRecordsPerPage,
        visitIndex,
    };
}
