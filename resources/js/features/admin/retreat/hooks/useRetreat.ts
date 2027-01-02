import { router } from '@inertiajs/react';
import { useCallback } from 'react';

import {
    buildRetreatActionUrls,
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/retreat/constants';
import type {
    Retreat,
    RetreatColumnAccessor,
    RetreatFilters,
    RetreatSortDirection,
} from '@/features/admin/retreat/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseRetreatProps {
    filters: RetreatFilters;
    indexUrl: string;
    currentPage: number;
}

export default function useRetreat({
    filters,
    indexUrl,
    currentPage,
}: UseRetreatProps) {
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
        (accessor: string, direction: RetreatSortDirection) => {
            const sortBy =
                SORT_ACCESSOR_TO_QUERY[accessor as RetreatColumnAccessor];
            if (!sortBy) {
                return;
            }
            resourceFilters.handleSortChange(sortBy, direction);
        },
        [resourceFilters],
    );

    const navigateToDetail = useCallback(
        (retreat: Retreat) => {
            const { detailUrl } = buildRetreatActionUrls(indexUrl, retreat.id);
            router.visit(detailUrl);
        },
        [indexUrl],
    );

    const navigateToDelete = useCallback(
        (retreat: Retreat) => {
            const { deleteConfirmationUrl } = buildRetreatActionUrls(
                indexUrl,
                retreat.id,
            );
            router.visit(deleteConfirmationUrl);
        },
        [indexUrl],
    );

    return {
        ...resourceFilters,
        perPage: String(filters.perPage ?? DEFAULT_PER_PAGE),
        searchRetreats: resourceFilters.handleSearchSubmit,
        resetFilters: resourceFilters.handleResetFilters,
        changeSort,
        changePage: resourceFilters.handlePageChange,
        changeRecordsPerPage: resourceFilters.handleRecordsPerPageChange,
        navigateToDetail,
        navigateToDelete,
    };
}
