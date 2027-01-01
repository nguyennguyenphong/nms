import { router } from '@inertiajs/react';
import { useCallback } from 'react';

import type {
    LogFilters,
    LogSortBy,
    LogSortDirection,
    TempleNotificationLog,
} from '@/features/admin/temple-notification-log/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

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
    });

    const changeSort = useCallback(
        (sortBy: string, sortDir: LogSortDirection) => {
            if (!isSortableColumn(sortBy)) {
                return;
            }
            resourceFilters.handleSortChange(sortBy, sortDir);
        },
        [resourceFilters],
    );

    const navigateToDetail = useCallback((log: TempleNotificationLog) => {
        router.visit(log.detail_url);
    }, []);

    const navigateToDelete = useCallback((log: TempleNotificationLog) => {
        router.visit(log.delete_confirmation_url);
    }, []);

    return {
        ...resourceFilters,
        searchLogs: resourceFilters.handleSearchSubmit,
        resetFilters: resourceFilters.handleResetFilters,
        changeSort,
        changeRecordsPerPage: resourceFilters.handleRecordsPerPageChange,
        changePage: resourceFilters.handlePageChange,
        navigateToDetail,
        navigateToDelete,
    };
}
