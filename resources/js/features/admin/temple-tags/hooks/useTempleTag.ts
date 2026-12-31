import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseTempleTagOptions {
    indexUrl: string;
    filters: BaseResourceFilters;
}

export function useTempleTag({ indexUrl, filters }: UseTempleTagOptions) {
    return useResourceFilters({
        indexUrl,
        filters,
        debounceMs: 300,
    });
}
