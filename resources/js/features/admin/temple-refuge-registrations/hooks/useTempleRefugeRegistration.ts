import { router } from '@inertiajs/react';

import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseTempleRefugeRegistrationOptions {
    indexUrl: string;
    createUrl?: string | null;
    filters: BaseResourceFilters;
}

export function useTempleRefugeRegistration({
    indexUrl,
    createUrl,
    filters,
}: UseTempleRefugeRegistrationOptions) {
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
