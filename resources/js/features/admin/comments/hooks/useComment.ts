import {
    type BaseResourceFilters,
    useResourceFilters,
} from '@/shared/hooks/useResourceFilters';

interface UseCommentOptions {
    indexUrl: string;
    filters: BaseResourceFilters;
}

export default function useComment({ indexUrl, filters }: UseCommentOptions) {
    return useResourceFilters({
        indexUrl,
        filters,
        debounceMs: 300,
    });
}
