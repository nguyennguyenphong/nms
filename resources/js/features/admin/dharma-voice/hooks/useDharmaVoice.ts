import { router } from '@inertiajs/react';
import { useCallback } from 'react';

import {
    buildDharmaVoiceActionUrls,
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
} from '@/features/admin/dharma-voice/constants';
import type {
    DharmaVoice,
    DharmaVoiceFilters,
} from '@/features/admin/dharma-voice/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseDharmaVoiceProps {
    filters: DharmaVoiceFilters;
    indexUrl: string;
    currentPage?: number;
}

export default function useDharmaVoice({
    filters,
    indexUrl,
    currentPage,
}: UseDharmaVoiceProps) {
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
        (voice: DharmaVoice) => {
            const { detailUrl } = buildDharmaVoiceActionUrls(
                indexUrl,
                voice.id,
            );
            router.visit(detailUrl);
        },
        [indexUrl],
    );

    const navigateToDelete = useCallback(
        (voice: DharmaVoice) => {
            const { deleteConfirmationUrl } = buildDharmaVoiceActionUrls(
                indexUrl,
                voice.id,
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
