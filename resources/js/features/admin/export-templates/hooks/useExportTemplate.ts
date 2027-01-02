import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseExportTemplateOptions {
    indexUrl: string;
    filters: BaseResourceFilters;
}

export function useExportTemplate({
    indexUrl,
    filters,
}: UseExportTemplateOptions) {
    return useResourceFilters({
        indexUrl,
        filters,
        debounceMs: 300,
    });
}
