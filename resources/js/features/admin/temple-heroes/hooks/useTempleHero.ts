import {
    useResourceFilters,
    type BaseResourceFilters,
} from '@/shared/hooks/useResourceFilters';

interface UseTempleHeroOptions {
    indexUrl: string;
    filters: BaseResourceFilters;
}

export default function useTempleHero({
    indexUrl,
    filters,
}: UseTempleHeroOptions) {
    return useResourceFilters({
        indexUrl,
        filters,
        debounceMs: 300,
    });
}
