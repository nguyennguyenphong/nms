import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
} from '@/features/admin/permission-role/constants';
import type { PermissionRoleFilters } from '@/features/admin/permission-role/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UsePermissionRoleOptions {
    indexUrl: string;
    filters: PermissionRoleFilters;
}

export function usePermissionRole({
    indexUrl,
    filters,
}: UsePermissionRoleOptions) {
    return useResourceFilters({
        indexUrl,
        filters,
        defaultSortBy: DEFAULT_SORT_BY,
        defaultSortDir: DEFAULT_SORT_DIR,
        debounceMs: 300,
    });
}
