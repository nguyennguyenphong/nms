import { router } from '@inertiajs/react';
import { useCallback, useState } from 'react';

import {
    buildCategoryActionUrls,
    type CategorySortDirection,
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_DIR,
} from '@/features/admin/shared/category/constants';

export interface BaseCategoryFilters<TSortBy extends string> {
    search: string | null;
    sortBy: TSortBy;
    sortDir: CategorySortDirection;
    perPage: number;
    page: number;
}

interface UseCategoryIndexOptions<TSortBy extends string, TAccessor extends string> {
    filters: BaseCategoryFilters<TSortBy>;
    indexUrl: string;
    currentPage: number;
    defaultSortBy: TSortBy;
    sortAccessorToQuery: Record<TAccessor, TSortBy>;
    isColumnAccessor: (value: string) => value is TAccessor;
}

export function useCategoryIndex<TSortBy extends string, TAccessor extends string>({
    filters,
    indexUrl,
    currentPage,
    defaultSortBy,
    sortAccessorToQuery,
    isColumnAccessor,
}: UseCategoryIndexOptions<TSortBy, TAccessor>) {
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
                sortBy: TSortBy;
                sortDir: CategorySortDirection;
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

    const searchCategories = useCallback(() => {
        visitIndex({ search, page: 1 }, true);
    }, [visitIndex, search]);

    const resetFilters = useCallback(() => {
        setSearch('');
        setPerPage(String(DEFAULT_PER_PAGE));
        visitIndex(
            {
                search: '',
                sortBy: defaultSortBy,
                sortDir: DEFAULT_SORT_DIR,
                perPage: DEFAULT_PER_PAGE,
                page: 1,
            },
            true,
        );
    }, [visitIndex, defaultSortBy]);

    const changeSort = useCallback(
        (accessor: string, direction: CategorySortDirection) => {
            if (!isColumnAccessor(accessor)) {
                return;
            }

            visitIndex({
                sortBy: sortAccessorToQuery[accessor],
                sortDir: direction,
                page: 1,
            });
        },
        [visitIndex, isColumnAccessor, sortAccessorToQuery],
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
        (category: { id: number }) => {
            const { detailUrl } = buildCategoryActionUrls(indexUrl, category.id);
            router.visit(detailUrl);
        },
        [indexUrl],
    );

    const navigateToDelete = useCallback(
        (category: { id: number }) => {
            const { deleteConfirmationUrl } = buildCategoryActionUrls(indexUrl, category.id);
            router.visit(deleteConfirmationUrl);
        },
        [indexUrl],
    );

    const hasActiveFilters =
        Boolean(search.trim() || filters.search?.trim()) ||
        filters.sortBy !== defaultSortBy ||
        filters.sortDir !== DEFAULT_SORT_DIR ||
        Number(perPage) !== DEFAULT_PER_PAGE;

    return {
        search,
        setSearch,
        perPage,
        fetching,
        hasActiveFilters,
        searchCategories,
        resetFilters,
        changeSort,
        changePage,
        changeRecordsPerPage,
        navigateToDetail,
        navigateToDelete,
    };
}
