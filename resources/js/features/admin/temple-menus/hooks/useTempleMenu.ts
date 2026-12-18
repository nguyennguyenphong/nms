import {
    type BaseResourceFilters,
    useResourceFilters,
} from '@/shared/hooks/useResourceFilters';

interface UseTempleMenuOptions {
    indexUrl: string;
    filters: BaseResourceFilters;
}

export function useTempleMenu({ indexUrl, filters }: UseTempleMenuOptions) {
    return useResourceFilters({
        indexUrl,
        filters,
        defaultSortBy: 'displayOrder',
        defaultSortDir: 'asc',
    });
}
