import { router } from '@inertiajs/react';
import { useCallback } from 'react';

import {
    buildCategoryActionUrls,
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
} from '@/features/admin/temple-gallery-category/constants';
import type { GalleryCategoryFilters } from '@/features/admin/temple-gallery-category/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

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
    const resourceFilters = useResourceFilters({
        indexUrl,
        filters: {
            ...filters,
            page: filters.page ?? currentPage,
        },
        defaultSortBy: DEFAULT_SORT_BY,
        defaultSortDir: DEFAULT_SORT_DIR,
        defaultPerPage: DEFAULT_PER_PAGE,
        debounceMs: 300,
    });

    const navigateToDetail = useCallback(
        (category: { id: number }) => {
            const { detailUrl } = buildCategoryActionUrls(indexUrl, category.id);
            router.visit(detailUrl);
        },
        [indexUrl],
    );

    const navigateToDelete = useCallback(
        (category: { id: number }) => {
            const { deleteConfirmationUrl } = buildCategoryActionUrls(
                indexUrl,
                category.id,
            );
            router.visit(deleteConfirmationUrl);
        },
        [indexUrl],
    );

    return {
        ...resourceFilters,
        searchCategories: resourceFilters.handleSearchSubmit,
        resetFilters: resourceFilters.handleResetFilters,
        changeSort: resourceFilters.handleSortChange,
        changePage: resourceFilters.handlePageChange,
        changeRecordsPerPage: resourceFilters.handleRecordsPerPageChange,
        navigateToDetail,
        navigateToDelete,
    };
}
