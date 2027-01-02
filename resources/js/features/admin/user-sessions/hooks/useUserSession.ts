import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UserSessionExtraFilters {
    status: string | null;
}

interface UseUserSessionOptions {
    indexUrl: string;
    filters: BaseResourceFilters & Partial<UserSessionExtraFilters>;
}

const EXTRA_FILTER_DEFAULTS: UserSessionExtraFilters = {
    status: null,
};

export function useUserSession({ indexUrl, filters }: UseUserSessionOptions) {
    return useResourceFilters({
        indexUrl,
        filters,
        defaultSortBy: 'lastActivityAt',
        extraFilterDefaults: EXTRA_FILTER_DEFAULTS,
        debounceMs: 300,
    });
}
