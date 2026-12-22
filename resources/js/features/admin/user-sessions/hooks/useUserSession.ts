import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseUserSessionOptions {
    indexUrl: string;
    filters: BaseResourceFilters;
}

export function useUserSession({ indexUrl, filters }: UseUserSessionOptions) {
    return useResourceFilters({
        indexUrl,
        filters,
        defaultSortBy: 'lastActivityAt',
    });
}
