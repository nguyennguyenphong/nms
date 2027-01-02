import {
    type BaseResourceFilters,
    useResourceFilters,
} from '@/shared/hooks/useResourceFilters';

interface UseFaqOptions {
    indexUrl: string;
    filters: BaseResourceFilters;
}

export default function useFaq({ indexUrl, filters }: UseFaqOptions) {
    return useResourceFilters({
        indexUrl,
        filters,
        debounceMs: 300,
    });
}
