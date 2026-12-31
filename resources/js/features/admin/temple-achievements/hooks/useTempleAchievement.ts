import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseTempleAchievementOptions {
    indexUrl: string;
    filters: BaseResourceFilters;
}

export function useTempleAchievement({
    indexUrl,
    filters,
}: UseTempleAchievementOptions) {
    return useResourceFilters({
        indexUrl,
        filters,
        debounceMs: 300,
    });
}
