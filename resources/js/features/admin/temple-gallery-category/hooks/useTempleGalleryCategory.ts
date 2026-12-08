import { useCategoryIndex } from '@/features/admin/shared/category/useCategoryIndex';
import {
    DEFAULT_SORT_BY,
    isColumnAccessor,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/temple-gallery-category/constants';
import type { GalleryCategoryFilters } from '@/features/admin/temple-gallery-category/types';

interface UseTempleGalleryCategoryProps {
    filters: GalleryCategoryFilters;
    indexUrl: string;
    currentPage: number;
}

export default function useTempleGalleryCategory({
    filters,
    indexUrl,
    currentPage,
}: UseTempleGalleryCategoryProps) {
    return useCategoryIndex({
        filters,
        indexUrl,
        currentPage,
        defaultSortBy: DEFAULT_SORT_BY,
        sortAccessorToQuery: SORT_ACCESSOR_TO_QUERY,
        isColumnAccessor,
    });
}
