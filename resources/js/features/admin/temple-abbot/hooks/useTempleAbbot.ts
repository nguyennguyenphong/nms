import { useCallback } from 'react';

import {
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/temple-abbot/constants';
import type {
    TempleAbbotFilters,
    TempleAbbotSortDirection,
} from '@/features/admin/temple-abbot/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseTempleAbbotProps {
    filters: TempleAbbotFilters;
    indexUrl: string;
    currentPage: number;
}

export default function useTempleAbbot({
    filters,
    indexUrl,
    currentPage,
}: UseTempleAbbotProps) {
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
        (accessor: string, direction: TempleAbbotSortDirection) => {
            const sortBy = SORT_ACCESSOR_TO_QUERY[accessor];
            if (!sortBy) {
                return;
            }
            resourceFilters.handleSortChange(sortBy, direction);
        },
        [resourceFilters],
    );

    return {
        ...resourceFilters,
        perPage: String(filters.perPage ?? DEFAULT_PER_PAGE),
        searchAbbots: resourceFilters.handleSearchSubmit,
        resetFilters: resourceFilters.handleResetFilters,
        changeSort,
        changeRecordsPerPage: resourceFilters.handleRecordsPerPageChange,
        visitIndex: resourceFilters.visit,
    };
}
