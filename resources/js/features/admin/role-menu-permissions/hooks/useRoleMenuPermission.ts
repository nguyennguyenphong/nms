import {
    type BaseResourceFilters,
    useResourceFilters,
} from '@/shared/hooks/useResourceFilters';

interface UseRoleMenuPermissionOptions {
    indexUrl: string;
    filters: BaseResourceFilters;
}

export function useRoleMenuPermission({
    indexUrl,
    filters,
}: UseRoleMenuPermissionOptions) {
    return useResourceFilters({
        indexUrl,
        filters,
        debounceMs: 300,
    });
}
