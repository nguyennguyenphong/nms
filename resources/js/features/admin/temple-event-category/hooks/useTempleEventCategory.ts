import { useCategoryIndex } from '@/features/admin/shared/category/useCategoryIndex';
import {
    DEFAULT_SORT_BY,
    isColumnAccessor,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/temple-event-category/constants';
import type { EventCategoryFilters } from '@/features/admin/temple-event-category/types';

interface UseTempleEventCategoryProps {
    filters: EventCategoryFilters;
    indexUrl: string;
    currentPage: number;
}

export default function useTempleEventCategory({
    filters,
    indexUrl,
    currentPage,
}: UseTempleEventCategoryProps) {
    return useCategoryIndex({
        filters,
        indexUrl,
        currentPage,
        defaultSortBy: DEFAULT_SORT_BY,
        sortAccessorToQuery: SORT_ACCESSOR_TO_QUERY,
        isColumnAccessor,
    });
}
