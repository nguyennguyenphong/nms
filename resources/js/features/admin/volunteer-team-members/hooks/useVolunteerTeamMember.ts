import {
    useResourceFilters,
    type BaseResourceFilters,
} from '@/shared/hooks/useResourceFilters';

export function useVolunteerTeamMember(
    indexUrl: string,
    filters: BaseResourceFilters,
) {
    return useResourceFilters({
        indexUrl,
        filters,
        debounceMs: 300,
    });
}
