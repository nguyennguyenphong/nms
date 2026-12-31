import {
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
} from '@/features/admin/buddhist/constants';
import type { BuddhistFilters } from '@/features/admin/buddhist/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseBuddhistProps {
    filters: BuddhistFilters;
    indexUrl: string;
    currentPage?: number;
}

export default function useBuddhist({
    filters,
    indexUrl,
    currentPage,
}: UseBuddhistProps) {
    return useResourceFilters({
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
}
