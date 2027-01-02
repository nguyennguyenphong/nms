import {
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
} from '@/features/admin/user/constants';
import type { UserFilters } from '@/features/admin/user/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseUserOptions {
    indexUrl: string;
    filters: UserFilters;
}

export function useUser({ indexUrl, filters }: UseUserOptions) {
    return useResourceFilters({
        indexUrl,
        filters,
        defaultSortBy: DEFAULT_SORT_BY,
        defaultSortDir: DEFAULT_SORT_DIR,
        defaultPerPage: DEFAULT_PER_PAGE,
        debounceMs: 300,
    });
}
