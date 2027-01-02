import {
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
} from '@/features/admin/charity-activity/constants';
import type { CharityActivityFilters } from '@/features/admin/charity-activity/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseCharityActivityProps {
    filters: CharityActivityFilters;
    indexUrl: string;
    currentPage?: number;
}

const EXTRA_FILTER_DEFAULTS = {
    status: null as string | null,
    fund_id: null as number | null,
};

export default function useCharityActivity({
    filters,
    indexUrl,
    currentPage,
}: UseCharityActivityProps) {
    return useResourceFilters({
        indexUrl,
        filters: {
            ...filters,
            page: currentPage,
        },
        defaultSortBy: DEFAULT_SORT_BY,
        defaultSortDir: DEFAULT_SORT_DIR,
        defaultPerPage: DEFAULT_PER_PAGE,
        extraFilterDefaults: EXTRA_FILTER_DEFAULTS,
        debounceMs: 300,
    });
}
