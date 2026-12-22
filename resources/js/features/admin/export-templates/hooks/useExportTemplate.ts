import { router } from '@inertiajs/react';

import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseExportTemplateOptions {
    indexUrl: string;
    createUrl?: string | null;
    filters: BaseResourceFilters;
}

export function useExportTemplate({
    indexUrl,
    createUrl,
    filters,
}: UseExportTemplateOptions) {
    const resourceFilters = useResourceFilters({
        indexUrl,
        filters,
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
