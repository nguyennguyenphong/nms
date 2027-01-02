import {
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
} from '@/features/admin/email-subscriber/constants';
import type { EmailSubscriberFilters } from '@/features/admin/email-subscriber/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseEmailSubscriberProps {
    filters: EmailSubscriberFilters;
    indexUrl: string;
    currentPage?: number;
}

export default function useEmailSubscriber({
    filters,
    indexUrl,
    currentPage,
}: UseEmailSubscriberProps) {
    return useResourceFilters({
        indexUrl,
        filters: {
            ...filters,
            page: filters.page ?? currentPage,
        },
        defaultSortBy: DEFAULT_SORT_BY,
        defaultSortDir: DEFAULT_SORT_DIR,
        defaultPerPage: DEFAULT_PER_PAGE,
        debounceMs: 300,
    });
}
