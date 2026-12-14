import { router } from '@inertiajs/react';
import { useState } from 'react';

import type {
    LogFilters,
    LogSortBy,
    LogSortDirection,
    TempleNotificationLog,
} from '@/features/admin/temple-notification-log/types';

interface UseTempleNotificationLogProps {
    filters: LogFilters;
    indexUrl: string;
    currentPage: number;
}

const sortableColumns = new Set<string>([
    'id',
    'channel',
    'status',
    'sentAt',
    'deliveredAt',
    'openedAt',
    'clickedAt',
    'createdAt',
    'updatedAt',
]);

function isSortableColumn(value: string): value is LogSortBy {
    return sortableColumns.has(value);
}

export default function useTempleNotificationLog({
    filters,
    indexUrl,
    currentPage,
}: UseTempleNotificationLogProps) {
    const [prevFilters, setPrevFilters] = useState({
        search: filters.search,
    });
    const [search, setSearch] = useState(filters.search ?? '');
    const [fetching, setFetching] = useState(false);

    if (prevFilters.search !== filters.search) {
        setPrevFilters({ search: filters.search });
        setSearch(filters.search ?? '');
    }

    function visitIndex(
        overrides: Partial<{
            search: string | null;
            sortBy: LogSortBy;
            sortDir: LogSortDirection;
            perPage: number;
            page: number;
        }> = {},
    ) {
        const nextSearch = overrides.search !== undefined ? overrides.search : search.trim() || null;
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

        setFetching(true);
        router.get(indexUrl, query, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            onFinish: () => setFetching(false),
        });
    }

    function searchLogs() {
        visitIndex({ page: 1 });
    }

    function resetFilters() {
        setSearch('');
        visitIndex({
            search: null,
            sortBy: 'updatedAt',
            sortDir: 'desc',
            page: 1,
        });
    }

    function changeSort(sortBy: string, sortDir: LogSortDirection) {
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

    function navigateToDetail(log: TempleNotificationLog) {
        router.visit(log.detail_url);
    }

    function navigateToDelete(log: TempleNotificationLog) {
        router.visit(log.delete_confirmation_url);
    }

    const hasActiveFilters = Boolean(filters.search);

    return {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        searchLogs,
        resetFilters,
        changeSort,
        changeRecordsPerPage,
        changePage,
        navigateToDetail,
        navigateToDelete,
    };
}
