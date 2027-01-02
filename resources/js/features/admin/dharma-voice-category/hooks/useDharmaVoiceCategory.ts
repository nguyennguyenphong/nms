import { router } from '@inertiajs/react';
import { useCallback } from 'react';

import {
    buildCategoryActionUrls,
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
} from '@/features/admin/dharma-voice-category/constants';
import type {
    DharmaVoiceCategory,
    DharmaVoiceCategoryFilters,
} from '@/features/admin/dharma-voice-category/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseDharmaVoiceCategoryProps {
    filters: DharmaVoiceCategoryFilters;
    indexUrl: string;
    currentPage?: number;
}

export default function useDharmaVoiceCategory({
    filters,
    indexUrl,
    currentPage,
}: UseDharmaVoiceCategoryProps) {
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
        (category: DharmaVoiceCategory) => {
            const { detailUrl } = buildCategoryActionUrls(
                indexUrl,
                category.id,
            );
            router.visit(detailUrl);
        },
        [indexUrl],
    );

    const navigateToDelete = useCallback(
        (category: DharmaVoiceCategory) => {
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
        navigateToDetail,
        navigateToDelete,
    };
}
