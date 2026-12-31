import {
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
} from '@/features/admin/monastic/constants';
import type { MonasticFilters } from '@/features/admin/monastic/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseMonasticProps {
    filters: MonasticFilters;
    indexUrl: string;
    currentPage?: number;
}

export default function useMonastic({
    filters,
    indexUrl,
    currentPage,
}: UseMonasticProps) {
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
