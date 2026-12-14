import { useCategoryIndex } from '@/features/admin/shared/category/useCategoryIndex';
import {
    DEFAULT_SORT_BY,
    isColumnAccessor,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/temple-gallery/constants';
import type { TempleGalleryFilters } from '@/features/admin/temple-gallery/types';

interface UseTempleGalleryProps {
    filters: TempleGalleryFilters;
    indexUrl: string;
    currentPage: number;
}

export default function useTempleGallery({
    filters,
    indexUrl,
    currentPage,
}: UseTempleGalleryProps) {
    return useCategoryIndex({
        filters,
        indexUrl,
        currentPage,
        defaultSortBy: DEFAULT_SORT_BY,
        sortAccessorToQuery: SORT_ACCESSOR_TO_QUERY,
        isColumnAccessor,
    });
}
