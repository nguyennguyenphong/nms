import { router } from '@inertiajs/react';
import { useCallback } from 'react';

import {
    buildRetreatCategoryActionUrls,
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    isColumnAccessor,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/retreat-category/constants';
import type {
    RetreatCategory,
    RetreatCategoryFilters,
    RetreatCategorySortDirection,
} from '@/features/admin/retreat-category/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseRetreatCategoryProps {
    filters: RetreatCategoryFilters;
    indexUrl: string;
    currentPage: number;
}

export default function useRetreatCategory({
    filters,
    indexUrl,
    currentPage,
}: UseRetreatCategoryProps) {
    const resourceFilters = useResourceFilters({
        indexUrl,
        filters: {
            ...filters,
            page: filters.page ?? currentPage,
        },
        defaultSortBy: DEFAULT_SORT_BY,
        defaultSortDir: DEFAULT_SORT_DIR,
        defaultPerPage: DEFAULT_PER_PAGE,
        debounceMs: 300,
    });

    const changeSort = useCallback(
        (accessor: string, direction: RetreatCategorySortDirection) => {
            if (!isColumnAccessor(accessor)) {
                return;
            }
            resourceFilters.handleSortChange(
                SORT_ACCESSOR_TO_QUERY[accessor],
                direction,
            );
        },
        [resourceFilters],
    );

    const navigateToDetail = useCallback(
        (category: RetreatCategory) => {
            const { detailUrl } = buildRetreatCategoryActionUrls(
                indexUrl,
                category.id,
            );
            router.visit(detailUrl);
        },
        [indexUrl],
    );

    const navigateToDelete = useCallback(
        (category: RetreatCategory) => {
            const { deleteConfirmationUrl } = buildRetreatCategoryActionUrls(
                indexUrl,
                category.id,
            );
            router.visit(deleteConfirmationUrl);
        },
        [indexUrl],
    );

    return {
        ...resourceFilters,
        perPage: String(filters.perPage ?? DEFAULT_PER_PAGE),
        searchCategories: resourceFilters.handleSearchSubmit,
        resetFilters: resourceFilters.handleResetFilters,
        changeSort,
        changePage: resourceFilters.handlePageChange,
        changeRecordsPerPage: resourceFilters.handleRecordsPerPageChange,
        navigateToDetail,
        navigateToDelete,
    };
}
