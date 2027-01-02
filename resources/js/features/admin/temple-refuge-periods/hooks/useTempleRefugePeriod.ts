import { router } from '@inertiajs/react';

import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseTempleRefugePeriodOptions {
    indexUrl: string;
    createUrl?: string | null;
    filters: BaseResourceFilters;
}

export function useTempleRefugePeriod({
    indexUrl,
    createUrl,
    filters,
}: UseTempleRefugePeriodOptions) {
    const resourceFilters = useResourceFilters({
        indexUrl,
        filters,
        debounceMs: 300,
    });

    const handleCreate = () => {
        if (createUrl) {
            router.visit(createUrl);
        }
    };

    return {
        ...resourceFilters,
        handleCreate,
    };
}
