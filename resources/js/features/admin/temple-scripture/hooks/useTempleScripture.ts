import { router } from '@inertiajs/react';
import { useCallback, useEffect, useRef, useState } from 'react';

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

export const SCRIPTURE_QUERY_TO_ACCESSOR: Record<string, string> = {
    title: 'title',
    slug: 'slug',
    author: 'author',
    download_count: 'download_count',
    view_count: 'view_count',
    is_featured: 'is_featured',
    is_public: 'is_public',
    created_at: 'created_at',
    updated_at: 'updated_at',
};

function isSortableColumn(value: string): value is TempleScriptureSortBy {
    return sortableColumns.has(value);
}

export default function useTempleScripture({
    filters,
    indexUrl,
    currentPage,
}: UseTempleScriptureProps) {
    const incomingSearch = filters.search ?? '';
    const [prevIncomingSearch, setPrevIncomingSearch] =
        useState(incomingSearch);
    const [search, setSearchState] = useState(incomingSearch);
    const [fetching, setFetching] = useState(false);
    const debounceRef = useRef<ReturnType<typeof setTimeout> | null>(null);
    const cancelTokenRef = useRef<{ cancel: () => void } | null>(null);

    if (prevIncomingSearch !== incomingSearch) {
        setPrevIncomingSearch(incomingSearch);
        setSearchState(incomingSearch);
    }

    const clearDebounce = useCallback(() => {
        if (debounceRef.current !== null) {
            clearTimeout(debounceRef.current);
            debounceRef.current = null;
        }
    }, []);

    useEffect(() => clearDebounce, [clearDebounce]);

    const hasActiveFilters =
        Boolean(search.trim() || filters.search?.trim()) ||
        filters.sort_by !== 'updated_at' ||
        filters.sort_dir !== 'desc' ||
        filters.per_page !== 10;

    const visitIndex = useCallback(
        (
            overrides: Partial<{
                search: string;
                sort_by: TempleScriptureSortBy;
                sort_dir: TempleScriptureSortDirection;
                per_page: number;
                page: number;
            }> = {},
            replace = true,
        ) => {
            clearDebounce();
            cancelTokenRef.current?.cancel();

            router.get(
                indexUrl,
                {
                    search: overrides.search ?? search.trim(),
                    sort_by: overrides.sort_by ?? filters.sort_by,
                    sort_dir: overrides.sort_dir ?? filters.sort_dir,
                    per_page: overrides.per_page ?? filters.per_page,
                    page: overrides.page ?? currentPage,
                },
                {
                    preserveState: true,
                    preserveScroll: true,
                    replace,
                    onCancelToken: (token) => {
                        cancelTokenRef.current = token;
                    },
                    onStart: () => setFetching(true),
                    onFinish: () => {
                        cancelTokenRef.current = null;
                        setFetching(false);
                    },
                },
            );
        },
        [
            clearDebounce,
            currentPage,
            filters.per_page,
            filters.sort_by,
            filters.sort_dir,
            indexUrl,
            search,
        ],
    );

    const setSearch = useCallback(
        (nextValue: string) => {
            setSearchState(nextValue);
            clearDebounce();
            debounceRef.current = setTimeout(() => {
                debounceRef.current = null;
                visitIndex({ search: nextValue.trim(), page: 1 }, true);
            }, 300);
        },
        [clearDebounce, visitIndex],
    );

    const searchScriptures = useCallback(() => {
        visitIndex({ search: search.trim(), page: 1 }, true);
    }, [search, visitIndex]);

    const resetFilters = useCallback(() => {
        clearDebounce();
        setSearchState('');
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
    }, [clearDebounce, visitIndex]);

    const changeSort = useCallback(
        (sortBy: string, sortDir: TempleScriptureSortDirection) => {
            if (!isSortableColumn(sortBy)) {
                return;
            }
            visitIndex({
                sort_by: sortBy,
                sort_dir: sortDir,
                page: 1,
            });
        },
        [visitIndex],
    );

    const changeRecordsPerPage = useCallback(
        (nextPerPage: number) => {
            visitIndex({
                per_page: nextPerPage,
                page: 1,
            });
        },
        [visitIndex],
    );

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
