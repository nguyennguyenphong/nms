import { useCategoryIndex } from '@/features/admin/shared/category/useCategoryIndex';
import {
    DEFAULT_SORT_BY,
    isColumnAccessor,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/temple-news-category/constants';
import type { NewsCategoryFilters } from '@/features/admin/temple-news-category/types';

interface UseTempleNewsCategoryProps {
    filters: NewsCategoryFilters;
    indexUrl: string;
    currentPage: number;
}

export default function useTempleNewsCategory({
    filters,
    indexUrl,
    currentPage,
}: UseTempleNewsCategoryProps) {
    return useCategoryIndex({
        filters,
        indexUrl,
        currentPage,
        defaultSortBy: DEFAULT_SORT_BY,
        sortAccessorToQuery: SORT_ACCESSOR_TO_QUERY,
        isColumnAccessor,
    });
}
