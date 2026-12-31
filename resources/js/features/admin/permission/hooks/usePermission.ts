import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
} from '@/features/admin/permission/constants';
import type { PermissionFilters } from '@/features/admin/permission/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UsePermissionOptions {
    indexUrl: string;
    filters: PermissionFilters;
}

export function usePermission({ indexUrl, filters }: UsePermissionOptions) {
    return useResourceFilters({
        indexUrl,
        filters,
        defaultSortBy: DEFAULT_SORT_BY,
        defaultSortDir: DEFAULT_SORT_DIR,
        debounceMs: 300,
    });
}
