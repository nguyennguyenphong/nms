import { useCallback } from 'react';

import {
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
} from '@/features/admin/donation/constants';
import type { DonationFilters } from '@/features/admin/donation/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseDonationProps {
    filters: DonationFilters;
    indexUrl: string;
    currentPage?: number;
}

const EXTRA_FILTER_DEFAULTS = {
    fundId: null as number | null,
    status: null as string | null,
    paymentMethod: null as string | null,
    charityActivityId: null as number | null,
};

export default function useDonation({
    filters,
    indexUrl,
    currentPage,
}: UseDonationProps) {
    const resourceFilters = useResourceFilters({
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
    const { setExtraFilter } = resourceFilters;

    const changeFundFilter = useCallback(
        (value: string | null) => {
            setExtraFilter('fundId', value ? Number(value) : null);
        },
        [setExtraFilter],
    );

    const changeStatusFilter = useCallback(
        (value: string | null) => {
            setExtraFilter('status', value || null);
        },
        [setExtraFilter],
    );

    const changePaymentMethodFilter = useCallback(
        (value: string | null) => {
            setExtraFilter('paymentMethod', value || null);
        },
        [setExtraFilter],
    );

    return {
        ...resourceFilters,
        changeFundFilter,
        changeStatusFilter,
        changePaymentMethodFilter,
    };
}
