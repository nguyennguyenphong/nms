import { router } from '@inertiajs/react';
import { useCallback } from 'react';

import {
    buildCategoryActionUrls,
    type CategorySortDirection,
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_DIR,
} from '@/features/admin/shared/category/constants';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

export interface BaseCategoryFilters<TSortBy extends string> {
    search: string | null;
    sortBy: TSortBy;
    sortDir: CategorySortDirection;
    perPage: number;
    page: number;
}

interface UseCategoryIndexOptions<
    TSortBy extends string,
    TAccessor extends string,
> {
    filters: BaseCategoryFilters<TSortBy>;
    indexUrl: string;
    currentPage: number;
    defaultSortBy: TSortBy;
    sortAccessorToQuery: Record<TAccessor, TSortBy>;
    isColumnAccessor: (value: string) => value is TAccessor;
}

export function useCategoryIndex<
    TSortBy extends string,
    TAccessor extends string,
>({
    filters,
    indexUrl,
    currentPage,
    defaultSortBy,
    sortAccessorToQuery,
    isColumnAccessor,
}: UseCategoryIndexOptions<TSortBy, TAccessor>) {
    const resourceFilters = useResourceFilters({
        indexUrl,
        filters: {
            ...filters,
            page: filters.page ?? currentPage,
        },
        defaultSortBy,
        defaultSortDir: DEFAULT_SORT_DIR,
        defaultPerPage: DEFAULT_PER_PAGE,
    });

    const changeSort = useCallback(
        (accessor: string, direction: CategorySortDirection) => {
            if (!isColumnAccessor(accessor)) {
                return;
            }
            resourceFilters.handleSortChange(
                sortAccessorToQuery[accessor],
                direction,
            );
        },
        [isColumnAccessor, resourceFilters, sortAccessorToQuery],
    );

    const navigateToDetail = useCallback(
        (category: { id: number }) => {
            const { detailUrl } = buildCategoryActionUrls(
                indexUrl,
                category.id,
            );
            router.visit(detailUrl);
        },
        [indexUrl],
    );

    const navigateToDelete = useCallback(
        (category: { id: number }) => {
            const { deleteConfirmationUrl } = buildCategoryActionUrls(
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
