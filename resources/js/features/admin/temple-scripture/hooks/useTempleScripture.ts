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

export default function useTempleScripture({
    filters,
    indexUrl,
    currentPage,
}: UseTempleScriptureProps) {
    const [search, setSearch] = useState(filters.search ?? '');
    const [fetching, setFetching] = useState(false);

    const hasActiveFilters = search.trim() !== '';

    const visitIndex = (
        overrides: Partial<{
            search: string | null;
            sortBy: TempleScriptureSortBy;
            sortDir: TempleScriptureSortDirection;
            perPage: number;
            page: number;
        }> = {},
    ) => {
        const nextSearch = overrides.search !== undefined ? overrides.search : search.trim() || null;

        router.get(
            indexUrl,
            {
                ...(nextSearch ? { search: nextSearch } : {}),
                sortBy: overrides.sortBy ?? filters.sortBy,
                sortDir: overrides.sortDir ?? filters.sortDir,
                perPage: overrides.perPage ?? filters.perPage,
                page: overrides.page ?? currentPage,
            },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onStart: () => setFetching(true),
                onFinish: () => setFetching(false),
            },
        );
    };

    const searchScriptures = (nextSearch?: string) => {
        const value = nextSearch !== undefined ? nextSearch : search;
        setSearch(value);
        visitIndex({
            search: value.trim() || null,
            page: 1,
        });
    };

    const resetFilters = () => {
        setSearch('');
        visitIndex({
            search: null,
            page: 1,
        });
    };

    const changeSort = (sortBy: TempleScriptureSortBy, sortDir: TempleScriptureSortDirection) => {
        visitIndex({
            sortBy,
            sortDir,
            page: 1,
        });
    };

    const changeRecordsPerPage = (perPage: number) => {
        visitIndex({
            perPage,
            page: 1,
        });
    };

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
