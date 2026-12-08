import { router } from '@inertiajs/react';
import { useCallback, useState } from 'react';

import {
    buildCategoryActionUrls,
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    isColumnAccessor,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/dharma-voice-category/constants';
import type {
    DharmaVoiceCategory,
    DharmaVoiceCategoryFilters,
    DharmaVoiceCategorySortBy,
    DharmaVoiceCategorySortDirection,
} from '@/features/admin/dharma-voice-category/types';

interface UseDharmaVoiceCategoryProps {
    filters: DharmaVoiceCategoryFilters;
    indexUrl: string;
    currentPage: number;
}

export default function useDharmaVoiceCategory({
    filters,
    indexUrl,
    currentPage,
}: UseDharmaVoiceCategoryProps) {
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
                sortBy: DharmaVoiceCategorySortBy;
                sortDir: DharmaVoiceCategorySortDirection;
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
                sortBy: DEFAULT_SORT_BY,
                sortDir: DEFAULT_SORT_DIR,
                perPage: DEFAULT_PER_PAGE,
                page: 1,
            },
            true,
        );
    }, [visitIndex]);

    const changeSort = useCallback(
        (accessor: string, direction: DharmaVoiceCategorySortDirection) => {
            if (!isColumnAccessor(accessor)) {
                return;
            }

            visitIndex({
                sortBy: SORT_ACCESSOR_TO_QUERY[accessor],
                sortDir: direction,
                page: 1,
            });
        },
        [visitIndex],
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
        (category: DharmaVoiceCategory) => {
            const { detailUrl } = buildCategoryActionUrls(indexUrl, category.id);
            router.visit(detailUrl);
        },
        [indexUrl],
    );

    const navigateToDelete = useCallback(
        (category: DharmaVoiceCategory) => {
            const { deleteConfirmationUrl } = buildCategoryActionUrls(indexUrl, category.id);
            router.visit(deleteConfirmationUrl);
        },
        [indexUrl],
    );

    const hasActiveFilters =
        Boolean(search.trim() || filters.search?.trim()) ||
        filters.sortBy !== DEFAULT_SORT_BY ||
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
