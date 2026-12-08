import { router } from '@inertiajs/react';
import { useCallback, useState } from 'react';

import type {
    TempleNewsFilters,
    TempleNewsSortBy,
    TempleNewsSortDirection,
} from '@/features/admin/temple-news/types';

interface UseTempleNewsProps {
    filters: TempleNewsFilters;
    indexUrl: string;
    currentPage: number;
}

const SORTABLE_COLUMNS = new Set<string>([
    'title',
    'slug',
    'status',
    'priority_level',
    'view_count',
    'published_at',
    'created_at',
    'updated_at',
]);

function isSortableColumn(value: string): value is TempleNewsSortBy {
    return SORTABLE_COLUMNS.has(value);
}

export default function useTempleNews({
    filters,
    indexUrl,
    currentPage,
}: UseTempleNewsProps) {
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
                sortBy: TempleNewsSortBy;
                sortDir: TempleNewsSortDirection;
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

    const searchNews = useCallback(() => {
        visitIndex({ search, page: 1 }, true);
    }, [visitIndex, search]);

    const resetFilters = useCallback(() => {
        setSearch('');
        setPerPage('10');
        visitIndex(
            {
                search: '',
                sortBy: 'updated_at',
                sortDir: 'desc',
                perPage: 10,
                page: 1,
            },
            true,
        );
    }, [visitIndex]);

    const changeSort = useCallback(
        (sortBy: string, direction: TempleNewsSortDirection) => {
            if (!isSortableColumn(sortBy)) {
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

    const navigateToDetail = useCallback(
        (news: { id: number }) => {
            router.visit(`${indexUrl.replace(/\/+$/, '')}/${news.id}`);
        },
        [indexUrl],
    );

    const navigateToDelete = useCallback(
        (news: { id: number }) => {
            router.visit(`${indexUrl.replace(/\/+$/, '')}/${news.id}/delete`);
        },
        [indexUrl],
    );

    const hasActiveFilters =
        Boolean(search.trim() || filters.search?.trim()) ||
        filters.sortBy !== 'updated_at' ||
        filters.sortDir !== 'desc' ||
        Number(perPage) !== 10;

    return {
        search,
        setSearch,
        perPage,
        fetching,
        hasActiveFilters,
        searchNews,
        resetFilters,
        changeSort,
        changeRecordsPerPage,
        visitIndex,
        navigateToDetail,
        navigateToDelete,
    };
}
