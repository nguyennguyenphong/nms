import { router } from '@inertiajs/react';
import { useState } from 'react';

import type {
    CampaignFilters,
    CampaignSortBy,
    CampaignSortDirection,
    TempleNotificationCampaign,
} from '@/features/admin/temple-notification-campaign/types';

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
    const [prevFilters, setPrevFilters] = useState({
        search: filters.search,
        categoryId: filters.categoryId,
        status: filters.status,
    });
    const [search, setSearch] = useState(filters.search ?? '');
    const [categoryId, setCategoryId] = useState(filters.categoryId ?? '');
    const [status, setStatus] = useState(filters.status ?? '');
    const [fetching, setFetching] = useState(false);

    if (
        prevFilters.search !== filters.search ||
        prevFilters.categoryId !== filters.categoryId ||
        prevFilters.status !== filters.status
    ) {
        setPrevFilters({
            search: filters.search,
            categoryId: filters.categoryId,
            status: filters.status,
        });
        setSearch(filters.search ?? '');
        setCategoryId(filters.categoryId ?? '');
        setStatus(filters.status ?? '');
    }

    function visitIndex(
        overrides: Partial<{
            search: string | null;
            categoryId: string | null;
            status: string | null;
            sortBy: CampaignSortBy;
            sortDir: CampaignSortDirection;
            perPage: number;
            page: number;
        }> = {},
    ) {
        const nextSearch = overrides.search !== undefined ? overrides.search : search.trim() || null;
        const nextCategoryId =
            overrides.categoryId !== undefined ? overrides.categoryId : categoryId || null;
        const nextStatus = overrides.status !== undefined ? overrides.status : status || null;
        const nextSortBy = overrides.sortBy ?? filters.sortBy;
        const nextSortDir = overrides.sortDir ?? filters.sortDir;
        const nextPerPage = overrides.perPage ?? filters.perPage;
        const nextPage = overrides.page ?? currentPage;

        const query: Record<string, string | number> = {
            sortBy: nextSortBy,
            sortDir: nextSortDir,
            perPage: nextPerPage,
            page: nextPage,
        };

        if (nextSearch) {
            query.search = nextSearch;
        }

        if (nextCategoryId) {
            query.categoryId = nextCategoryId;
        }

        if (nextStatus) {
            query.status = nextStatus;
        }

        setFetching(true);
        router.get(indexUrl, query, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            onFinish: () => setFetching(false),
        });
    }

    function searchCampaigns() {
        visitIndex({ page: 1 });
    }

    function changeCategory(nextValue: string | null) {
        const normalized = nextValue ?? '';
        setCategoryId(normalized);
        visitIndex({ categoryId: normalized || null, page: 1 });
    }

    function changeStatus(nextValue: string | null) {
        const normalized = nextValue ?? '';
        setStatus(normalized);
        visitIndex({ status: normalized || null, page: 1 });
    }

    function resetFilters() {
        setSearch('');
        setCategoryId('');
        setStatus('');
        visitIndex({
            search: null,
            categoryId: null,
            status: null,
            sortBy: 'updatedAt',
            sortDir: 'desc',
            page: 1,
        });
    }

    function changeSort(sortBy: string, sortDir: CampaignSortDirection) {
        if (!isSortableColumn(sortBy)) {
            return;
        }

        visitIndex({ sortBy, sortDir, page: 1 });
    }

    function changeRecordsPerPage(perPage: number) {
        visitIndex({ perPage, page: 1 });
    }

    function changePage(page: number) {
        visitIndex({ page });
    }

    function navigateToDetail(campaign: TempleNotificationCampaign) {
        router.visit(campaign.detail_url);
    }

    function navigateToDelete(campaign: TempleNotificationCampaign) {
        router.visit(campaign.delete_confirmation_url);
    }

    const hasActiveFilters = Boolean(
        filters.search || filters.categoryId || filters.status,
    );

    return {
        search,
        setSearch,
        categoryId,
        status,
        fetching,
        hasActiveFilters,
        searchCampaigns,
        changeCategory,
        changeStatus,
        resetFilters,
        changeSort,
        changeRecordsPerPage,
        changePage,
        navigateToDetail,
        navigateToDelete,
        visitIndex,
    };
}
