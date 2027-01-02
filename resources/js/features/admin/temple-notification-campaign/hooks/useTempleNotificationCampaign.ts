import { router } from '@inertiajs/react';
import { useCallback } from 'react';

import type {
    CampaignFilters,
    CampaignSortBy,
    CampaignSortDirection,
    TempleNotificationCampaign,
} from '@/features/admin/temple-notification-campaign/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseTempleNotificationCampaignProps {
    filters: CampaignFilters;
    indexUrl: string;
    currentPage: number;
}

const sortableColumns = new Set<string>([
    'id',
    'title',
    'channel',
    'targetType',
    'scheduleType',
    'scheduledAt',
    'sentAt',
    'status',
    'createdAt',
    'updatedAt',
]);

function isSortableColumn(value: string): value is CampaignSortBy {
    return sortableColumns.has(value);
}

export default function useTempleNotificationCampaign({
    filters,
    indexUrl,
    currentPage,
}: UseTempleNotificationCampaignProps) {
    const resourceFilters = useResourceFilters({
        indexUrl,
        filters: {
            ...filters,
            page: filters.page ?? currentPage,
        },
        defaultSortBy: 'updatedAt',
        defaultSortDir: 'desc',
        defaultPerPage: 10,
        debounceMs: 300,
        extraFilterDefaults: {
            categoryId: null as string | null,
            status: null as string | null,
        },
    });

    const changeSort = useCallback(
        (sortBy: string, sortDir: CampaignSortDirection) => {
            if (!isSortableColumn(sortBy)) {
                return;
            }
            resourceFilters.handleSortChange(sortBy, sortDir);
        },
        [resourceFilters],
    );

    const navigateToDetail = useCallback(
        (campaign: TempleNotificationCampaign) => {
            router.visit(campaign.detail_url);
        },
        [],
    );

    const navigateToDelete = useCallback(
        (campaign: TempleNotificationCampaign) => {
            router.visit(campaign.delete_confirmation_url);
        },
        [],
    );

    return {
        ...resourceFilters,
        categoryId: filters.categoryId ?? '',
        status: filters.status ?? '',
        searchCampaigns: resourceFilters.handleSearchSubmit,
        changeCategory: (nextValue: string | null) =>
            resourceFilters.setExtraFilter('categoryId', nextValue || null),
        changeStatus: (nextValue: string | null) =>
            resourceFilters.setExtraFilter('status', nextValue || null),
        resetFilters: resourceFilters.handleResetFilters,
        changeSort,
        changeRecordsPerPage: resourceFilters.handleRecordsPerPageChange,
        changePage: resourceFilters.handlePageChange,
        navigateToDetail,
        navigateToDelete,
        visitIndex: resourceFilters.visit,
    };
}
