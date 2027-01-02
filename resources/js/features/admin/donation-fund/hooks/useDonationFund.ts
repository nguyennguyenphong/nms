import {
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
} from '@/features/admin/donation-fund/constants';
import type { DonationFundFilters } from '@/features/admin/donation-fund/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseDonationFundProps {
    filters: DonationFundFilters;
    indexUrl: string;
    currentPage?: number;
}

export default function useDonationFund({
    filters,
    indexUrl,
    currentPage,
}: UseDonationFundProps) {
    return useResourceFilters({
        indexUrl,
        filters: {
            ...filters,
            page: currentPage,
        },
        defaultSortBy: DEFAULT_SORT_BY,
        defaultSortDir: DEFAULT_SORT_DIR,
        defaultPerPage: DEFAULT_PER_PAGE,
        debounceMs: 300,
    });
}
