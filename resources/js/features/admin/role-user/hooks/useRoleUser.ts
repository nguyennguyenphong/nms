import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
} from '@/features/admin/role-user/constants';
import type { RoleUserFilters } from '@/features/admin/role-user/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseRoleUserOptions {
    indexUrl: string;
    filters: RoleUserFilters;
}

export function useRoleUser({ indexUrl, filters }: UseRoleUserOptions) {
    return useResourceFilters({
        indexUrl,
        filters,
        defaultSortBy: DEFAULT_SORT_BY,
        defaultSortDir: DEFAULT_SORT_DIR,
        debounceMs: 300,
    });
}
