import {
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
} from '@/features/admin/pages/constants';
import type { PageFilters } from '@/features/admin/pages/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UsePageOptions {
    indexUrl: string;
    filters: PageFilters;
}

const EXTRA_FILTER_DEFAULTS = {
    status: null as string | null,
    systemType: null as string | null,
};

export function usePages({ indexUrl, filters }: UsePageOptions) {
    return useResourceFilters({
        indexUrl,
        filters,
        defaultSortBy: DEFAULT_SORT_BY,
        defaultSortDir: DEFAULT_SORT_DIR,
        defaultPerPage: DEFAULT_PER_PAGE,
        extraFilterDefaults: EXTRA_FILTER_DEFAULTS,
        debounceMs: 300,
    });
}
