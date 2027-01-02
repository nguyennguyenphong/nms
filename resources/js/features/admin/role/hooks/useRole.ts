import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
} from '@/features/admin/role/constants';
import type { RoleFilters } from '@/features/admin/role/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseRoleOptions {
    indexUrl: string;
    filters: RoleFilters;
}

export function useRole({ indexUrl, filters }: UseRoleOptions) {
    return useResourceFilters({
        indexUrl,
        filters,
        defaultSortBy: DEFAULT_SORT_BY,
        defaultSortDir: DEFAULT_SORT_DIR,
        debounceMs: 300,
    });
}
